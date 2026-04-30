<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()        { return view('pages.home',         ['title' => 'Pharmdel — Bespoke Pharmacy Solutions']); }
    public function deliveryApp() { return view('pages.delivery-app',  ['title' => 'Delivery App | Pharmdel']); }
    public function patientApp()  { return view('pages.patient-app',   ['title' => 'Patient App | Pharmdel']); }
    public function scanToShelf() { return view('pages.scan-to-shelf', ['title' => 'Scan to Shelf']); }
    public function pgds()        { return view('pages.pgds',          ['title' => 'PGDs | Pharmdel']); }
    public function websites()    { return view('pages.websites',       ['title' => 'Websites | Pharmdel']); }
    public function bookDemo()    { return view('pages.book-demo',      ['title' => 'Book a Demo | Pharmdel']); }
    public function contact()     { return view('pages.contact',        ['title' => 'Contact | Pharmdel']); }

    public function contactSubmit(Request $request)
    {
        $request->validate([
            'first_name'      => 'required|string|max:100',
            'last_name'       => 'required|string|max:100',
            'email'           => 'required|email|max:200',
            'phone'           => 'required|string|max:30',
            'pharmacy_name'   => 'required|string|max:200',
            'pharmacy_address'=> 'required|string|max:300',
            'num_pharmacies'  => 'required|integer|min:1',
        ]);

        return redirect()->route('contact')->with('success', true);
    }

    public function bookDemoSubmit(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'pharmacy'   => 'required|string|max:200',
            'date'       => 'required|string',
            'time'       => 'required|string',
        ]);

        return redirect()->route('book-demo')->with('booked', [
            'date' => $request->date,
            'time' => $request->time,
        ]);
    }
}
