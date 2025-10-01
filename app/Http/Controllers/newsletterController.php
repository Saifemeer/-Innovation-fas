<?php

namespace App\Http\Controllers;

use App\Models\Newsletter;
use Illuminate\Http\Request;
use App\Exports\NewsletterExport;
use Maatwebsite\Excel\Facades\Excel;

class NewsletterController extends Controller
{
    // Store subscriber (frontend)
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:newsletters,email',
        ]);

        Newsletter::create([
            'email' => $request->email,
        ]);

        return back()->with('success', 'Thank you for subscribing!');
    }

    // Show subscribers list (admin)
    public function index()
    {
        $subscribers = Newsletter::latest()->paginate(10);
        return view('admin.newsletter', compact('subscribers'));
    }

    // Delete subscriber
    public function destroy(Newsletter $newsletter)
    {
        $newsletter->delete();
        return back()->with('success', 'Subscriber deleted successfully.');
    }

    // Export as CSV
    public function exportCsv()
    {
        return Excel::download(new NewsletterExport, 'newsletter.csv');
    }

    // Export as Excel
    public function exportExcel()
    {
        return Excel::download(new NewsletterExport, 'newsletter.xlsx');
    }
}
