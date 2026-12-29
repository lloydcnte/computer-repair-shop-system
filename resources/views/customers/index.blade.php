@extends('layouts.app')

@section('title', 'Customers')

@section('content')

<div class="page-heading" style="display:flex;justify-content:space-between;align-items:center;gap:15px;flex-wrap:wrap;">

    <div>
        <h1>Customer Management</h1>
        <p>View and manage your registered customers.</p>
    </div>

</div>

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<p style="margin: 0 0 10px; font-size: 13px; color: #737373;">Right-click a customer (or press and hold on a phone) to open their account, Edit or Delete.</p>

<div class="card list-page">

    <form method="GET" action="{{ route('customers.index') }}"
          style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap; margin-bottom: 22px;">

        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Search ID, name or phone number..."
               style="flex: 1; min-width: 200px;">

        <button type="submit" class="primary-button pc-button"
                style="height: 44px; padding: 0 18px; border: none; cursor: pointer;">
            Filter
        </button>

        <a href="{{ route('customers.index') }}" class="pc-button"
           style="display: inline-flex; align-items: center; justify-content: center; height: 44px; padding: 0 15px; background: #e5e5e5; color: #374151; text-decoration: none; border-radius: 5px;">
            Clear
        </a>
    </form>

    <p class="showing">Showing {{ $customers->count() }} customer record(s).</p>

    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; table-layout: fixed;">

            <thead>
                <tr>
                    <th style="width:16%;text-align:left;">Customer ID</th>
                    <th style="width:22%;text-align:left;">First Name</th>
                    <th style="width:22%;text-align:left;">Last Name</th>
                    <th style="width:25%;text-align:left;">Phone</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($customers as $customer)

                    <tr>

                        <td>
                            {{ $customer->code }}
                        </td>

                        <td>
                            {{ $customer->first_name }}
                        </td>

                        <td>
                            {{ $customer->last_name }}
                        </td>

                        <td>
                            {{ $customer->phone }}
                        </td>

                        <td class="row-actions" style="display: none;">

                            <div style="display:flex;justify-content:center;align-items:center;gap:8px;flex-wrap:nowrap;">

                                <form method="POST" action="{{ route('customers.impersonate', $customer->id) }}" style="margin:0;">
                                    @csrf
                                    <button type="submit">Open account</button>
                                </form>

                                <a href="{{ route('customers.edit', $customer->id) }}"
                                   class="pc-button"
                                   style="display:inline-flex;align-items:center;justify-content:center;width:65px;height:34px;box-sizing:border-box;background:#525252;color:white;font-size:14px;border-radius:5px;text-decoration:none;flex-shrink:0;">
                                    Edit
                                </a>

                                <form method="POST"
                                      action="{{ route('customers.destroy', $customer->id) }}"
                                      style="margin:0;flex-shrink:0;"
                                      onsubmit="return confirm('Are you sure you want to delete this customer?');">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="pc-button"
                                            style="display:inline-flex;align-items:center;justify-content:center;width:65px;height:34px;box-sizing:border-box;background:#ef4444;color:white;font-size:14px;border:none;border-radius:5px;cursor:pointer;">
                                        Delete
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="4" style="padding:20px;text-align:center;color:#737373;">
                            No customers found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@include('partials.row-menu')

@endsection