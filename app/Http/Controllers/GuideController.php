<?php

namespace App\Http\Controllers;

use App\Services\Guides;
use App\Services\Spreadsheets\BudgetTemplateWriter;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class GuideController extends Controller
{
    public function index(Guides $guides): View
    {
        return view('guides.index', ['guides' => $guides->all()]);
    }

    public function show(string $slug, Guides $guides): View
    {
        $key = $guides->keyForSlug($slug) ?? abort(404);

        return view('guides.show', [
            'key' => $key,
            'guide' => config("guides.guides.{$key}"),
            'content' => $guides->content($key),
            'updatedOn' => $guides->updatedOn($key),
            'related' => collect($guides->all())->except($key)->keys()->take(3)->all(),
        ]);
    }

    public function budgetTemplate(BudgetTemplateWriter $writer): BinaryFileResponse
    {
        return response()
            ->download($writer->write(), __('guides.template.file_name').'.xlsx')
            ->deleteFileAfterSend();
    }
}
