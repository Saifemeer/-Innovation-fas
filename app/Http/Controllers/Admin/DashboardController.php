<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\PortfolioItem;
use App\Models\Blog;
use App\Models\Faq;
use App\Models\Newsletter;
use App\Models\TeamMember;
use App\Models\PricingPlan;
use App\Models\User; 
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Counts
        $servicesCount = Service::count();
        $portfolioCount = PortfolioItem::count();
        $blogCount = Blog::count();
        $subscriberCount = Newsletter::count();
        
        // 🛑 FIX 1: Registered Users ki ginti (Admin ko chhod kar)
        $userCount = User::where('role', '!=', 'admin')->count(); 
        
        // 🛑 FIX 2: Recent Users ki list (Latest 5 users, sirf non-admin)
        $recentUsers = User::where('role', '!=', 'admin')
                           ->latest()
                           ->take(5)
                           ->get();


        // Recent updates (latest 5 records)
        $recentBlogs = Blog::latest()->take(3)->get();
        $recentPortfolios = PortfolioItem::latest()->take(2)->get();

        // Section Checklist
        $faqsCount = Faq::count();
        $teamCount = TeamMember::count();
        $pricingCount = PricingPlan::count();

        return view('admin.home', compact(
            'servicesCount',
            'portfolioCount',
            'blogCount',
            'subscriberCount',
            'recentBlogs',
            'recentPortfolios',
            'faqsCount',
            'teamCount',
            'pricingCount',
            'userCount', 
            'recentUsers' // 🛑 FIX 3: Recent users ki list view mein pass ki gayi
        ));
    }
}
