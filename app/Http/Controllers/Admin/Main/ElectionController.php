<?php

namespace App\Http\Controllers\Admin\Main;

use App\Http\Controllers\Controller;
use App\Models\Election;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ElectionController extends Controller
{
    public function index()
    {
        Election::ensureTableExists();

        $elections = Election::orderBy('display_order', 'asc')
            ->orderByDesc('published_date')
            ->orderByDesc('published_time')
            ->orderByDesc('id')
            ->get();

        return view('pages.admin.main.election.index', compact('elections'));
    }

    public function create()
    {
        Election::ensureTableExists();
        $categories = Election::categories();
        $nextOrder = ((int) Election::max('display_order')) + 1;

        return view('pages.admin.main.election.create', compact('categories', 'nextOrder'));
    }

    public function store(Request $request)
    {
        Election::ensureTableExists();

        $request->validate([
            'title'          => ['required', 'string', 'max:255'],
            'category'       => ['required', 'string', 'max:80'],
            'published_date' => ['nullable', 'date'],
            'published_time' => ['nullable', 'string', 'max:20'],
            'display_order'  => ['nullable', 'integer', 'min:1'],
            'description'    => ['nullable', 'string'],
            'document_file'  => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png,webp', 'max:20480'],
        ]);

        $election = new Election();
        $election->term = '2027 - 2031';
        $election->category = $request->input('category');
        $election->title = trim($request->input('title'));
        $election->published_date = $request->input('published_date') ?: now()->setTimezone('Asia/Kolkata')->toDateString();
        $election->published_time = $request->filled('published_time') ? trim($request->input('published_time')) : null;
        $election->display_order = (int) ($request->input('display_order') ?: 1);
        $election->description = $request->input('description');
        $election->is_active = $request->boolean('is_active', true);

        if ($request->hasFile('document_file')) {
            $election->document_file = $this->uploadDocument($request->file('document_file'), $election->title);
        }

        $election->save();

        return redirect()->route('admin.election.index')->with('success', 'Election 2027 - 2031 entry added successfully.');
    }

    public function edit($id)
    {
        Election::ensureTableExists();
        $election = Election::findOrFail($id);
        $categories = Election::categories();

        return view('pages.admin.main.election.edit', compact('election', 'categories'));
    }

    public function update(Request $request, $id)
    {
        Election::ensureTableExists();
        $election = Election::findOrFail($id);

        $request->validate([
            'title'          => ['required', 'string', 'max:255'],
            'category'       => ['required', 'string', 'max:80'],
            'published_date' => ['nullable', 'date'],
            'published_time' => ['nullable', 'string', 'max:20'],
            'display_order'  => ['nullable', 'integer', 'min:1'],
            'description'    => ['nullable', 'string'],
            'document_file'  => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png,webp', 'max:20480'],
        ]);

        $election->category = $request->input('category');
        $election->title = trim($request->input('title'));
        $election->published_date = $request->input('published_date') ?: $election->published_date;
        $election->published_time = $request->filled('published_time') ? trim($request->input('published_time')) : null;
        $election->display_order = (int) ($request->input('display_order') ?: 1);
        $election->description = $request->input('description');
        $election->is_active = $request->boolean('is_active', false);

        if ($request->boolean('remove_document') && !empty($election->document_file)) {
            $this->deleteOldFile($election->document_file);
            $election->document_file = null;
        }

        if ($request->hasFile('document_file')) {
            if (!empty($election->document_file)) {
                $this->deleteOldFile($election->document_file);
            }
            $election->document_file = $this->uploadDocument($request->file('document_file'), $election->title);
        }

        $election->save();

        return redirect()->route('admin.election.index')->with('success', 'Election 2027 - 2031 entry updated successfully.');
    }

    public function destroy($id)
    {
        Election::ensureTableExists();
        $election = Election::findOrFail($id);

        if (!empty($election->document_file)) {
            $this->deleteOldFile($election->document_file);
        }

        $election->delete();

        return redirect()->route('admin.election.index')->with('success', 'Election 2027 - 2031 entry deleted.');
    }

    protected function uploadDocument($file, string $title): string
    {
        $dir = public_path('storage/main/elections');
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }

        $slug = Str::slug(Str::limit($title, 50, '')) ?: 'election-doc';
        $ext = strtolower($file->getClientOriginalExtension() ?: 'pdf');
        $filename = $slug . '_' . time() . '.' . $ext;
        $file->move($dir, $filename);

        return '/storage/main/elections/' . $filename;
    }

    protected function deleteOldFile(string $relativePath): void
    {
        $full = public_path(ltrim($relativePath, '/'));
        if (is_file($full)) {
            @unlink($full);
        }
    }
}
