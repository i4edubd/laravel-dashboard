<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Display a listing of customers.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('customers.index');
    }

    /**
     * Show the form for creating a new customer.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('customers.create');
    }

    /**
     * Store a newly created customer in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Validation and storage logic would go here
        return redirect()->route('customers.index')
            ->with('success', 'Customer created successfully.');
    }

    /**
     * Display the specified customer.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     * 
     * @TODO: Replace mock data with actual database query
     * @TODO: Add error handling for non-existent customers (404)
     * @TODO: Example: $customer = Customer::findOrFail($id);
     */
    public function show($id)
    {
        // TEMPORARY: Using mock data for demonstration
        // In production, replace with: $customer = Customer::findOrFail($id);
        $customer = (object) [
            'id' => $id,
            'name' => 'John Doe',
            'email' => 'john.doe@example.com',
            'phone' => '+1 234 567 8900',
            'address' => 'San Francisco, USA',
            'connection_type' => 'PPPoE',
            'bandwidth' => '50 Mbps',
            'monthly_fee' => '$49.99',
            'status' => 'Active',
            'username' => 'johndoe',
            'created_at' => '2024-01-15',
            'package' => 'Premium 50 Mbps',
            'ip_address' => '192.168.1.100',
            'mac_address' => '00:1A:2B:3C:4D:5E',
            'download_speed' => '50 Mbps',
            'upload_speed' => '20 Mbps',
            'last_online' => '2 hours ago',
            'data_used' => '245.5 GB',
            'router_model' => 'Mikrotik RB750',
        ];

        return view('customers.show', compact('customer'));
    }

    /**
     * Show the form for editing the specified customer.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     * 
     * @TODO: Replace mock data with actual database query
     * @TODO: Add error handling for non-existent customers (404)
     * @TODO: Example: $customer = Customer::findOrFail($id);
     */
    public function edit($id)
    {
        // TEMPORARY: Using mock data for demonstration
        // In production, replace with: $customer = Customer::findOrFail($id);
        $customer = (object) [
            'id' => $id,
            'name' => 'John Doe',
            'email' => 'john.doe@example.com',
        ];

        return view('customers.edit', compact('customer'));
    }

    /**
     * Update the specified customer in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        // Validation and update logic would go here
        return redirect()->route('customers.show', $id)
            ->with('success', 'Customer updated successfully.');
    }

    /**
     * Remove the specified customer from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        // Delete logic would go here
        return redirect()->route('customers.index')
            ->with('success', 'Customer deleted successfully.');
    }
}
