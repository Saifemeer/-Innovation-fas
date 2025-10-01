<?php

namespace App\Exports;

use App\Models\Newsletter;
use App\Models\NewsletterSubscriber;
use Maatwebsite\Excel\Concerns\FromCollection;

class NewsletterExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
       // Sirf required columns export karen
        return Newsletter::select('id', 'email', 'created_at')->get();
    }
}
