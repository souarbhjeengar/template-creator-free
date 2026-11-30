<?php

namespace App\Http\Controllers;

use App\Models\LegalTemplate;
use App\Services\PdfRenderingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;

class TemplateController extends Controller
{
    /**
     * Display a listing of legal templates.
     */
    public function index(Request $request): InertiaResponse
    {
        $search = trim((string) $request->input('search', ''));

        $templates = LegalTemplate::query()
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%")
                        ->orWhere('subject', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Templates/Index', [
            'templates' => $templates,
            'filters' => [
                'search' => $search,
            ],
            'placeholders' => LegalTemplate::canonicalPlaceholderKeys(),
            'categorizedPlaceholders' => LegalTemplate::canonicalPlaceholdersCategorized(),
            'sampleDataEnglish' => LegalTemplate::sampleData(false),
            'sampleDataHindi' => LegalTemplate::sampleData(true),
        ]);
    }

    /**
     * Store a newly created template in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:100', 'unique:legal_templates,code'],
            'subject' => ['nullable', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'is_active' => ['boolean'],
            'is_hindi' => ['boolean'],
            'footer_type' => ['nullable', 'in:text,image'],
            'footer_text' => ['nullable', 'string'],
            'header_image' => ['nullable', 'image', 'max:5120'],
            'footer_image' => ['nullable', 'image', 'max:5120'],
            'signature_image' => ['nullable', 'image', 'max:5120'],
        ]);

        if (empty($validated['code'])) {
            $validated['code'] = 'TPL_' . strtoupper(Str::random(8));
        }

        if ($request->hasFile('header_image')) {
            $validated['header_image_path'] = $request->file('header_image')->store('templates/headers', 'public');
        }

        if ($request->hasFile('footer_image')) {
            $validated['footer_image_path'] = $request->file('footer_image')->store('templates/footers', 'public');
        }

        if ($request->hasFile('signature_image')) {
            $validated['signature_image_path'] = $request->file('signature_image')->store('templates/signatures', 'public');
        }

        LegalTemplate::create($validated);

        return redirect()->route('templates.index')->with('success', 'Template created successfully.');
    }

    /**
     * Update the specified template in storage.
     */
    public function update(Request $request, LegalTemplate $template): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:100', 'unique:legal_templates,code,' . $template->id],
            'subject' => ['nullable', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'is_active' => ['boolean'],
            'is_hindi' => ['boolean'],
            'footer_type' => ['nullable', 'in:text,image'],
            'footer_text' => ['nullable', 'string'],
            'header_image' => ['nullable', 'image', 'max:5120'],
            'footer_image' => ['nullable', 'image', 'max:5120'],
            'signature_image' => ['nullable', 'image', 'max:5120'],
            'remove_header_image' => ['nullable', 'boolean'],
            'remove_footer_image' => ['nullable', 'boolean'],
            'remove_signature_image' => ['nullable', 'boolean'],
        ]);

        if (!empty($validated['remove_header_image'])) {
            if ($template->header_image_path) {
                Storage::disk('public')->delete($template->header_image_path);
            }
            $validated['header_image_path'] = null;
        }

        if (!empty($validated['remove_footer_image'])) {
            if ($template->footer_image_path) {
                Storage::disk('public')->delete($template->footer_image_path);
            }
            $validated['footer_image_path'] = null;
        }

        if (!empty($validated['remove_signature_image'])) {
            if ($template->signature_image_path) {
                Storage::disk('public')->delete($template->signature_image_path);
            }
            $validated['signature_image_path'] = null;
        }

        if ($request->hasFile('header_image')) {
            if ($template->header_image_path) {
                Storage::disk('public')->delete($template->header_image_path);
            }
            $validated['header_image_path'] = $request->file('header_image')->store('templates/headers', 'public');
        }

        if ($request->hasFile('footer_image')) {
            if ($template->footer_image_path) {
                Storage::disk('public')->delete($template->footer_image_path);
            }
            $validated['footer_image_path'] = $request->file('footer_image')->store('templates/footers', 'public');
        }

        if ($request->hasFile('signature_image')) {
            if ($template->signature_image_path) {
                Storage::disk('public')->delete($template->signature_image_path);
            }
            $validated['signature_image_path'] = $request->file('signature_image')->store('templates/signatures', 'public');
        }

        $template->update($validated);

        return redirect()->route('templates.index')->with('success', 'Template updated successfully.');
    }

    /**
     * Remove the specified template from storage.
     */
    public function destroy(LegalTemplate $template): RedirectResponse
    {
        if ($template->header_image_path) {
            Storage::disk('public')->delete($template->header_image_path);
        }
        if ($template->footer_image_path) {
            Storage::disk('public')->delete($template->footer_image_path);
        }
        if ($template->signature_image_path) {
            Storage::disk('public')->delete($template->signature_image_path);
        }

        $template->delete();

        return redirect()->route('templates.index')->with('success', 'Template deleted successfully.');
    }

    /**
     * Duplicate an existing template.
     */
    public function duplicate(LegalTemplate $template): RedirectResponse
    {
        $clone = $template->replicate([
            'header_image_path',
            'footer_image_path',
            'signature_image_path',
        ]);

        $clone->name = $template->name . ' (Copy)';
        $clone->code = 'TPL_' . strtoupper(Str::random(8));

        // Copy image files if present
        if ($template->header_image_path && Storage::disk('public')->exists($template->header_image_path)) {
            $ext = pathinfo($template->header_image_path, PATHINFO_EXTENSION);
            $newPath = 'templates/headers/' . Str::random(40) . '.' . $ext;
            Storage::disk('public')->copy($template->header_image_path, $newPath);
            $clone->header_image_path = $newPath;
        }

        if ($template->footer_image_path && Storage::disk('public')->exists($template->footer_image_path)) {
            $ext = pathinfo($template->footer_image_path, PATHINFO_EXTENSION);
            $newPath = 'templates/footers/' . Str::random(40) . '.' . $ext;
            Storage::disk('public')->copy($template->footer_image_path, $newPath);
            $clone->footer_image_path = $newPath;
        }

        if ($template->signature_image_path && Storage::disk('public')->exists($template->signature_image_path)) {
            $ext = pathinfo($template->signature_image_path, PATHINFO_EXTENSION);
            $newPath = 'templates/signatures/' . Str::random(40) . '.' . $ext;
            Storage::disk('public')->copy($template->signature_image_path, $newPath);
            $clone->signature_image_path = $newPath;
        }

        $clone->save();

        return redirect()->route('templates.index')->with('success', 'Template duplicated successfully.');
    }

    /**
     * Render and stream template as PDF preview with sample data.
     */
    public function previewPdf(LegalTemplate $template, PdfRenderingService $pdfService): Response
    {
        return $pdfService->renderTemplatePdf($template, null, Str::slug($template->name) . '-preview.pdf');
    }
}
