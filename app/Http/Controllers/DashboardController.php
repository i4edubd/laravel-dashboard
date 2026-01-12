<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display the appropriate dashboard based on user role.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // In a real application, you would check the authenticated user's role
        // and redirect to the appropriate dashboard

        // For demonstration purposes, we'll default to super-admin
        return $this->superAdmin();
    }

    /**
     * Display Super Admin dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function superAdmin()
    {
        return view('dashboards.super-admin');
    }

    /**
     * Display Developer dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function developer()
    {
        return view('dashboards.developer');
    }

    /**
     * Display Group Admin dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function groupAdmin()
    {
        return view('dashboards.group-admin');
    }

    /**
     * Display Operator dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function operator()
    {
        return view('dashboards.operator');
    }

    /**
     * Display Suboperator dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function suboperator()
    {
        return view('dashboards.suboperator');
    }

    /**
     * Display Manager dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function manager()
    {
        return view('dashboards.manager');
    }

    /**
     * Display Card Distributor dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function cardDistributor()
    {
        return view('dashboards.card-distributor');
    }

    /**
     * Display Hotspot User dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function hotspotUser()
    {
        return view('dashboards.hotspot-user');
    }

    /**
     * Display PPPoE User dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function pppoeUser()
    {
        return view('dashboards.pppoe-user');
    }
}
