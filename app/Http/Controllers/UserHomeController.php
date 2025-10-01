<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\WhyChooseUs;
use App\Models\PortfolioItem;
use App\Models\PricingPlan;
use App\Models\Statistic;
use App\Models\TeamMember;
use App\Models\Blog; // 👈 Blog Model ko import karna na bhoolen
use App\Models\Footer;
use App\Models\PortfolioCategory;
use League\Uri\Contracts\PortInterface;

class UserHomeController extends Controller
{
    public function index()
    {
        $services = Service::where('is_active', true)
            ->orderBy('sort_order')
            ->orderByDesc('created_at')
            ->get();

        $whyChooseUs = WhyChooseUs::orderBy('sort_order')->get();

        $items = PortfolioItem::with('category')
            ->orderBy('id', 'desc')
            ->take(6)
            ->get();

        $stats = Statistic::all();

        $members = TeamMember::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $faqs = Faq::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $plans = PricingPlan::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        // 👇 Latest blogs bhi fetch karna
        $blogs = Blog::latest()->paginate(6);

        $footer = Footer::where('is_active', true)
    ->orderBy('sort_order')
    ->first();

$categories = PortfolioCategory::orderBy('name')->get();

        return view('user.home', compact(
            'services',
            'whyChooseUs',
            'items',
            'stats',
            'members',
            'faqs',
            'plans',
            'blogs',
            'footer',
            'categories'
        ));
    }
}
