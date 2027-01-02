<?php

namespace App\Http\Controllers;

use App\Models\Repair;
use Illuminate\Http\Request;

class RepairmanController extends Controller
{
    // List of repair jobs the repairman can update
    public function index(Request $request)
    {
        // Fully paid repairs are done and disappear from the repairman's list
        $all = Repair::with(['customer', 'parts.addedBy', 'services', 'billing'])
            ->where('repairman_id', $request->user()->id)
            // First come, first served: unfinished jobs first, oldest first
            ->orderByRaw("CASE WHEN status IN ('Completed', 'Cancelled') THEN 1 ELSE 0 END")
            ->oldest('id')
            ->get()
            ->reject(fn ($r) => $r->isPaid())
            ->values();

        // Number of jobs per status for the filter tabs
        $counts = $all->countBy('status');

        $repairs = $request->filled('status')
            ? $all->where('status', $request->status)->values()
            : $all;

        return view('repairman.jobs', ['repairs' => $repairs, 'counts' => $counts]);
    }

    // Update the status of a repair. Recorded in the history automatically.
    public function updateStatus(Request $request, $id)
    {
        $repair = Repair::findOrFail($id);

        // A repairman can only update repairs assigned to him
        abort_unless($repair->repairman_id === $request->user()->id, 403);

        $data = $request->validate([
            'status' => 'required|in:Pending,In Progress,Completed,Cancelled',
            'parts_eta' => 'nullable|required_with:parts_eta_end|date',
            'parts_eta_end' => 'nullable|date|after_or_equal:parts_eta',
        ], [
            'parts_eta.required_with' => 'Choose the first date of the range.',
            'parts_eta_end.after_or_equal' => 'The last date must be the same as or after the first date.',
        ]);

        // A finished or cancelled repair is no longer waiting for a part
        $finished = in_array($data['status'], ['Completed', 'Cancelled'], true);
        $newFrom = $finished ? null : ($data['parts_eta'] ?? null);
        $newTo = $newFrom ? ($data['parts_eta_end'] ?? null) : null;

        $oldText = $repair->partsEtaText();
        $probe = new Repair(['parts_eta' => $newFrom, 'parts_eta_end' => $newTo]);
        $newText = $probe->partsEtaText();

        if ($data['status'] === $repair->status && $newText === $oldText) {
            return back()->with('open_repair', $repair->id)->with('success', 'No changes made.');
        }

        $note = null;
        if ($newText && $newText !== $oldText) {
            $note = 'Waiting for replacement part. Estimated arrival: ' . $newText;
        } elseif ($oldText && ! $newText) {
            $note = 'No longer waiting for a replacement part';
        }

        $repair->update(['parts_eta' => $newFrom, 'parts_eta_end' => $newTo]);
        $repair->recordStatus($data['status'], $request->user(), $note);

        \App\Models\ActivityLog::record('repair_status', "Repair {$repair->code} set to {$data['status']}");

        return back()->with('open_repair', $repair->id)->with('success', "Repair {$repair->code} marked as {$data['status']}.");
    }

    // The repairman writes down a material he used and its price. Staff and the customer see it automatically.
    public function addMaterial(Request $request, $id)
    {
        $repair = Repair::findOrFail($id);
        abort_unless($repair->repairman_id === $request->user()->id, 403);

        if ($repair->status === 'Completed') {
            return back()->with('open_repair', $repair->id)->with('error', 'This repair is already Completed, so materials can no longer be added.');
        }

        $data = $request->validate([
            'part_name' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1|max:1000',
            'unit_price' => 'required|numeric|min:0|max:1000000',
        ]);

        $repair->parts()->create($data + ['added_by' => $request->user()->id]);

        \App\Models\ActivityLog::record('material_added', "Repair {$repair->code}: added {$data['quantity']} x {$data['part_name']} ({$data['brand']}) at ₱{$data['unit_price']}");

        return back()->with('open_repair', $repair->id)->with('success', "Material added to repair {$repair->code}.");
    }

    // A repairman can remove only the materials he added himself, and not after payment started.
    public function removeMaterial(Request $request, $id, $partId)
    {
        $repair = Repair::with('billing')->findOrFail($id);
        abort_unless($repair->repairman_id === $request->user()->id, 403);

        if ($repair->status === 'Completed') {
            return back()->with('open_repair', $repair->id)->with('error', 'This repair is already Completed, so materials can no longer be removed.');
        }

        $part = $repair->parts()->findOrFail($partId);
        abort_unless($part->added_by === $request->user()->id, 403);

        if (($repair->billing->amount_paid ?? 0) > 0) {
            return back()->with('open_repair', $repair->id)->with('error', 'This repair already has a payment, so materials can no longer be removed.');
        }

        $part->delete();

        \App\Models\ActivityLog::record('material_removed', "Repair {$repair->code}: removed {$part->part_name}");

        return back()->with('open_repair', $repair->id)->with('success', 'Material removed.');
    }

    // The repairman writes down his service fee.
    public function addLabor(Request $request, $id)
    {
        $repair = Repair::findOrFail($id);
        abort_unless($repair->repairman_id === $request->user()->id, 403);

        if ($repair->status !== 'Completed') {
            return back()->with('open_repair', $repair->id)->with('error', 'You can add the service fee only after the repair is marked Completed.');
        }

        if ($repair->services()->exists()) {
            return back()->with('open_repair', $repair->id)->with('error', 'The service fee was already added. Remove it first if you need to change it.');
        }

        $data = $request->validate([
            'cost' => 'required|numeric|min:0|max:1000000',
        ]);

        $data['service_name'] = 'Service fee';

        $repair->services()->create($data + ['added_by' => $request->user()->id]);

        \App\Models\ActivityLog::record('labor_added', "Repair {$repair->code}: added service fee {$data['service_name']} at ₱{$data['cost']}");

        return back()->with('open_repair', $repair->id)->with('success', "Service fee added to repair {$repair->code}.");
    }

    public function removeLabor(Request $request, $id, $serviceId)
    {
        $repair = Repair::with('billing')->findOrFail($id);
        abort_unless($repair->repairman_id === $request->user()->id, 403);

        $service = $repair->services()->findOrFail($serviceId);
        abort_unless($service->added_by === $request->user()->id, 403);

        if (($repair->billing->amount_paid ?? 0) > 0) {
            return back()->with('open_repair', $repair->id)->with('error', 'This repair already has a payment, so the service fee can no longer be removed.');
        }

        $service->delete();

        \App\Models\ActivityLog::record('labor_removed', "Repair {$repair->code}: removed service fee {$service->service_name}");

        return back()->with('open_repair', $repair->id)->with('success', 'Service fee removed.');
    }

    // The repairman edits his own profile from the My Profile modal
    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $request->merge([
            'username' => strtolower(trim((string) $request->input('username'))),
            'name' => trim((string) $request->input('name')),
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'min:3', 'max:30', 'regex:/^[a-z0-9_.-]+$/', \Illuminate\Validation\Rule::unique('users', 'username')->ignore($user->id)],
            'phone' => ['required', 'regex:/^\d{11}$/'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'phone.regex' => 'Contact number must be exactly 11 digits.',
            'username.regex' => 'Username may only contain letters, numbers, dots, dashes and underscores.',
            'avatar.image' => 'The profile picture must be an image.',
            'avatar.max' => 'The profile picture must not be larger than 2 MB.',
        ]);

        if ($request->hasFile('avatar')) {
            $dir = public_path('avatars');
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }

            $file = $request->file('avatar');
            $filename = $user->id . '-' . time() . '.' . $file->extension();
            $file->move($dir, $filename);

            if ($user->avatar && is_file($dir . '/' . $user->avatar)) {
                @unlink($dir . '/' . $user->avatar);
            }

            $user->avatar = $filename;
        }

        $user->name = $data['name'];
        $user->username = $data['username'];
        $user->phone = $data['phone'];
        $user->save();

        \App\Models\ActivityLog::record('profile_updated', 'Updated own profile');

        return response()->json([
            'message' => 'Profile updated successfully.',
            'user' => [
                'name' => $user->name,
                'username' => $user->username,
                'phone' => $user->phone,
                'avatar_url' => $user->avatarUrl(),
                'initial' => strtoupper(mb_substr($user->name, 0, 1)),
            ],
        ]);
    }
}
