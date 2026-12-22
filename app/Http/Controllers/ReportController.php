<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\ArticleComment;
use App\Models\Report;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'type' => ['required', Rule::in(['article', 'comment'])],
            'id' => ['required', 'integer'],
            'reason' => ['required', Rule::in(array_keys(Report::REASONS))],
            'details' => ['nullable', 'string', 'max:1000'],
        ]);

        $model = $data['type'] === 'article'
            ? Article::findOrFail($data['id'])
            : ArticleComment::findOrFail($data['id']);

        $report = Report::firstOrCreate([
            'user_id' => $request->user()->id,
            'reportable_type' => $model::class,
            'reportable_id' => $model->id,
        ], [
            'reason' => $data['reason'],
            'details' => $data['details'] ?? null,
            'status' => 'open',
        ]);

        return back()->with('status', $report->wasRecentlyCreated
            ? 'Laporan terkirim. Terima kasih sudah menjaga komunitas.'
            : 'Kamu sudah pernah melaporkan konten ini.');
    }
}
