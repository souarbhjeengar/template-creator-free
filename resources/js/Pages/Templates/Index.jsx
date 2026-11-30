import { Head, useForm, usePage, router, Link } from '@inertiajs/react';
import { useState, useMemo, useRef } from 'react';
import {
    Plus,
    Search,
    FileText,
    Copy,
    Trash2,
    Edit3,
    ExternalLink,
    CheckCircle2,
    XCircle,
    UploadCloud,
    X,
    Sparkles,
    Type,
    FileCode,
    Languages,
    AlertCircle,
} from 'lucide-react';
import TinyEditor from '@/Components/TinyEditor';

const emptyForm = {
    name: '',
    code: '',
    subject: '',
    body: '',
    footer_type: 'text',
    footer_text: '',
    footer_image: null,
    is_active: true,
    is_hindi: false,
    header_image: null,
    signature_image: null,
    remove_header_image: false,
    remove_footer_image: false,
    remove_signature_image: false,
    _method: 'post',
};

export default function Index({
    templates = { data: [] },
    filters = {},
    placeholders = [],
    categorizedPlaceholders = {},
    sampleDataEnglish = {},
    sampleDataHindi = {},
}) {
    const { flash } = usePage().props;
    const [search, setSearch] = useState(filters.search || '');
    const [modalOpen, setModalOpen] = useState(false);
    const [editing, setEditing] = useState(null);
    const [variableSearch, setVariableSearch] = useState('');
    const [activeCategory, setActiveCategory] = useState('All');
    const [headerPreview, setHeaderPreview] = useState(null);
    const [footerPreview, setFooterPreview] = useState(null);
    const [signaturePreview, setSignaturePreview] = useState(null);

    const form = useForm(emptyForm);

    const categories = useMemo(() => {
        const keys = Object.keys(categorizedPlaceholders || {});
        return keys.length > 0 ? ['All', ...keys] : ['All'];
    }, [categorizedPlaceholders]);

    const variableLabels = useMemo(() => {
        const map = {};
        Object.values(categorizedPlaceholders || {}).forEach((group) => {
            if (Array.isArray(group)) {
                group.forEach((item) => {
                    if (item?.key) map[item.key] = item.label || item.key;
                });
            }
        });
        return map;
    }, [categorizedPlaceholders]);

    const filteredPlaceholders = useMemo(() => {
        let list = placeholders;
        if (activeCategory !== 'All' && categorizedPlaceholders?.[activeCategory]) {
            list = categorizedPlaceholders[activeCategory].map((i) => i.key);
        }
        if (!variableSearch.trim()) return list;
        const q = variableSearch.trim().toLowerCase();
        return list.filter((p) => {
            const label = (variableLabels[p] || '').toLowerCase();
            return p.toLowerCase().includes(q) || label.includes(q);
        });
    }, [placeholders, categorizedPlaceholders, activeCategory, variableSearch, variableLabels]);

    const handleSearchSubmit = (e) => {
        e.preventDefault();
        router.get('/', { search }, { preserveState: true, replace: true });
    };

    const openCreate = () => {
        setEditing(null);
        setHeaderPreview(null);
        setFooterPreview(null);
        setSignaturePreview(null);
        form.setData({ ...emptyForm, _method: 'post' });
        form.clearErrors();
        setModalOpen(true);
    };

    const openEdit = (template) => {
        setEditing(template);
        setHeaderPreview(template.header_image_url || null);
        setFooterPreview(template.footer_image_url || null);
        setSignaturePreview(template.signature_image_url || null);
        form.setData({
            name: template.name || '',
            code: template.code || '',
            subject: template.subject || '',
            body: template.body || '',
            footer_type: template.footer_type || 'text',
            footer_text: template.footer_text || '',
            footer_image: null,
            is_active: Boolean(template.is_active),
            is_hindi: Boolean(template.is_hindi),
            header_image: null,
            signature_image: null,
            remove_header_image: false,
            remove_footer_image: false,
            remove_signature_image: false,
            _method: 'post',
        });
        form.clearErrors();
        setModalOpen(true);
    };

    const closeModal = () => {
        setModalOpen(false);
        setEditing(null);
        form.reset();
        form.clearErrors();
    };

    const insertPlaceholder = (key) => {
        const token = `{{${key}}}`;
        if (window.tinymce && window.tinymce.activeEditor) {
            window.tinymce.activeEditor.execCommand('mceInsertContent', false, token);
        } else {
            form.setData('body', `${form.data.body || ''}${form.data.body ? ' ' : ''}${token}`);
        }
    };

    const handleSubmit = (e) => {
        e.preventDefault();
        const url = editing ? `/templates/${editing.id}` : '/templates';
        form.post(url, {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => {
                closeModal();
            },
        });
    };

    const handleDelete = (template) => {
        if (confirm(`Are you sure you want to delete template "${template.name}"?`)) {
            router.delete(`/templates/${template.id}`, { preserveScroll: true });
        }
    };

    const handleDuplicate = (template) => {
        router.post(`/templates/${template.id}/duplicate`, {}, { preserveScroll: true });
    };

    return (
        <div className="min-h-screen bg-slate-50 flex flex-col font-sans">
            <Head title="Legal Template Creator" />

            {/* Top Navigation */}
            <header className="bg-white border-b border-slate-200 sticky top-0 z-30 shadow-xs">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                    <div className="flex items-center gap-3">
                        <div className="w-10 h-10 rounded-xl bg-indigo-600 flex items-center justify-center text-white shadow-md shadow-indigo-200">
                            <FileCode className="w-6 h-6" />
                        </div>
                        <div>
                            <h1 className="text-lg font-bold text-slate-900 tracking-tight leading-tight">
                                Legal Template Creator
                            </h1>
                            <p className="text-xs text-slate-500 font-medium">
                                Standalone Authoring, KrutiDev & High-Fidelity PDF Engine
                            </p>
                        </div>
                    </div>
                    <div className="flex items-center gap-3">
                        <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <span className="w-2 h-2 rounded-full bg-emerald-500 animate-pulse" />
                            Ready (Port 8002)
                        </span>
                        <button
                            type="button"
                            onClick={openCreate}
                            className="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-sm transition-colors shadow-sm"
                        >
                            <Plus className="w-4 h-4" />
                            Create Template
                        </button>
                    </div>
                </div>
            </header>

            {/* Main Content */}
            <main className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex-1 w-full">
                {/* Flash Messages */}
                {flash?.success && (
                    <div className="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center gap-3 text-sm shadow-xs">
                        <CheckCircle2 className="w-5 h-5 text-emerald-600 shrink-0" />
                        <span>{flash.success}</span>
                    </div>
                )}
                {flash?.error && (
                    <div className="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 flex items-center gap-3 text-sm shadow-xs">
                        <AlertCircle className="w-5 h-5 text-rose-600 shrink-0" />
                        <span>{flash.error}</span>
                    </div>
                )}

                {/* Search & Actions Bar */}
                <div className="bg-white rounded-2xl border border-slate-200 p-4 mb-6 flex flex-col sm:flex-row gap-4 items-center justify-between shadow-xs">
                    <form onSubmit={handleSearchSubmit} className="relative w-full sm:w-96">
                        <Search className="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
                        <input
                            type="text"
                            value={search}
                            onChange={(e) => setSearch(e.target.value)}
                            placeholder="Search templates by name, code or subject..."
                            className="w-full pl-10 pr-4 py-2 rounded-lg border border-slate-200 text-sm focus:outline-hidden focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-slate-50/50"
                        />
                    </form>
                    <div className="text-xs text-slate-500 font-medium">
                        Showing <strong className="text-slate-800">{templates.data?.length || 0}</strong> templates
                    </div>
                </div>

                {/* Templates Table Card */}
                <div className="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
                    <div className="overflow-x-auto">
                        <table className="w-full text-left text-sm">
                            <thead className="bg-slate-50/80 border-b border-slate-200 text-xs text-slate-500 uppercase tracking-wider font-semibold">
                                <tr>
                                    <th className="py-3.5 px-6">Template Name & Code</th>
                                    <th className="py-3.5 px-6">Language / Script</th>
                                    <th className="py-3.5 px-6">Notice Subject</th>
                                    <th className="py-3.5 px-6 text-center">Status</th>
                                    <th className="py-3.5 px-6 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-100">
                                {templates.data?.length === 0 ? (
                                    <tr>
                                        <td colSpan={5} className="py-12 text-center text-slate-400">
                                            No legal templates found. Click <strong>Create Template</strong> to build your first template.
                                        </td>
                                    </tr>
                                ) : (
                                    templates.data?.map((tpl) => (
                                        <tr key={tpl.id} className="hover:bg-slate-50/50 transition-colors">
                                            <td className="py-4 px-6">
                                                <div className="font-semibold text-slate-900">{tpl.display_name || tpl.name}</div>
                                                <div className="font-mono text-xs text-slate-400 mt-0.5">{tpl.code}</div>
                                            </td>
                                            <td className="py-4 px-6">
                                                {tpl.is_hindi ? (
                                                    <span className="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                                        <Languages className="w-3.5 h-3.5 text-amber-600" />
                                                        Hindi (KrutiDev)
                                                    </span>
                                                ) : (
                                                    <span className="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                                        <Type className="w-3.5 h-3.5 text-blue-600" />
                                                        English
                                                    </span>
                                                )}
                                            </td>
                                            <td className="py-4 px-6 max-w-xs truncate text-slate-600 text-xs">
                                                {tpl.display_subject || tpl.subject || '—'}
                                            </td>
                                            <td className="py-4 px-6 text-center">
                                                {tpl.is_active ? (
                                                    <span className="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                        <span className="w-1.5 h-1.5 rounded-full bg-emerald-500" />
                                                        Active
                                                    </span>
                                                ) : (
                                                    <span className="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                                                        Inactive
                                                    </span>
                                                )}
                                            </td>
                                            <td className="py-4 px-6 text-right">
                                                <div className="flex items-center justify-end gap-1.5">
                                                    <a
                                                        href={`/templates/${tpl.id}/preview`}
                                                        target="_blank"
                                                        rel="noopener noreferrer"
                                                        className="p-1.5 rounded-lg border border-slate-200 text-slate-500 hover:text-indigo-600 hover:border-indigo-300 transition-colors"
                                                        title="Preview Live PDF"
                                                    >
                                                        <ExternalLink className="w-4 h-4" />
                                                    </a>
                                                    <button
                                                        type="button"
                                                        onClick={() => openEdit(tpl)}
                                                        className="p-1.5 rounded-lg border border-slate-200 text-slate-500 hover:text-emerald-600 hover:border-emerald-300 transition-colors"
                                                        title="Edit Template"
                                                    >
                                                        <Edit3 className="w-4 h-4" />
                                                    </button>
                                                    <button
                                                        type="button"
                                                        onClick={() => handleDuplicate(tpl)}
                                                        className="p-1.5 rounded-lg border border-slate-200 text-slate-500 hover:text-amber-600 hover:border-amber-300 transition-colors"
                                                        title="Duplicate Template"
                                                    >
                                                        <Copy className="w-4 h-4" />
                                                    </button>
                                                    <button
                                                        type="button"
                                                        onClick={() => handleDelete(tpl)}
                                                        className="p-1.5 rounded-lg border border-slate-200 text-slate-500 hover:text-rose-600 hover:border-rose-300 transition-colors"
                                                        title="Delete Template"
                                                    >
                                                        <Trash2 className="w-4 h-4" />
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    ))
                                )}
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>

            {/* Modal: Create / Edit Template */}
            {modalOpen && (
                <div className="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
                    <div className="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-5xl max-h-[92vh] flex flex-col overflow-hidden animate-in fade-in zoom-in-95 duration-150">
                        {/* Modal Header */}
                        <div className="px-6 py-4 border-b border-slate-200 flex items-center justify-between bg-slate-50/50">
                            <div>
                                <h2 className="text-lg font-bold text-slate-900">
                                    {editing ? 'Edit Legal Template' : 'Create Legal Template'}
                                </h2>
                                <p className="text-xs text-slate-500">
                                    Configure template content, insert variables, and preview PDF output.
                                </p>
                            </div>
                            <button
                                type="button"
                                onClick={closeModal}
                                className="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors"
                            >
                                <X className="w-5 h-5" />
                            </button>
                        </div>

                        {/* Modal Body */}
                        <form onSubmit={handleSubmit} className="flex-1 overflow-y-auto p-6 space-y-6">
                            {/* Row 1: Name, Code, Hindi & Active Toggles */}
                            <div className="grid grid-cols-1 md:grid-cols-4 gap-4">
                                <div className="md:col-span-2">
                                    <label className="block text-xs font-semibold text-slate-700 uppercase mb-1">
                                        Template Name *
                                    </label>
                                    <input
                                        type="text"
                                        required
                                        value={form.data.name}
                                        onChange={(e) => form.setData('name', e.target.value)}
                                        placeholder="e.g. Loan Recall Demand Notice"
                                        className="w-full px-3.5 py-2 rounded-lg border border-slate-200 text-sm focus:ring-2 focus:ring-indigo-500"
                                    />
                                    {form.errors.name && <p className="text-xs text-rose-500 mt-1">{form.errors.name}</p>}
                                </div>
                                <div>
                                    <label className="block text-xs font-semibold text-slate-700 uppercase mb-1">
                                        Template Code
                                    </label>
                                    <input
                                        type="text"
                                        value={form.data.code}
                                        onChange={(e) => form.setData('code', e.target.value)}
                                        placeholder="e.g. TPL_LEGAL_01"
                                        className="w-full px-3.5 py-2 rounded-lg border border-slate-200 text-sm font-mono focus:ring-2 focus:ring-indigo-500"
                                    />
                                    {form.errors.code && <p className="text-xs text-rose-500 mt-1">{form.errors.code}</p>}
                                </div>
                                <div className="flex items-center gap-4 pt-6">
                                    <label className="flex items-center gap-2 cursor-pointer">
                                        <input
                                            type="checkbox"
                                            checked={form.data.is_hindi}
                                            onChange={(e) => form.setData('is_hindi', e.target.checked)}
                                            className="w-4 h-4 rounded text-indigo-600 focus:ring-indigo-500"
                                        />
                                        <span className="text-sm font-medium text-slate-700">Hindi (KrutiDev)</span>
                                    </label>
                                    <label className="flex items-center gap-2 cursor-pointer">
                                        <input
                                            type="checkbox"
                                            checked={form.data.is_active}
                                            onChange={(e) => form.setData('is_active', e.target.checked)}
                                            className="w-4 h-4 rounded text-indigo-600 focus:ring-indigo-500"
                                        />
                                        <span className="text-sm font-medium text-slate-700">Active</span>
                                    </label>
                                </div>
                            </div>

                            {/* Row 2: Subject */}
                            <div>
                                <label className="block text-xs font-semibold text-slate-700 uppercase mb-1">
                                    Notice Subject Line
                                </label>
                                <input
                                    type="text"
                                    value={form.data.subject}
                                    onChange={(e) => form.setData('subject', e.target.value)}
                                    placeholder="e.g. Notice regarding loan account {{account_number}}"
                                    className="w-full px-3.5 py-2 rounded-lg border border-slate-200 text-sm focus:ring-2 focus:ring-indigo-500"
                                />
                                {form.errors.subject && <p className="text-xs text-rose-500 mt-1">{form.errors.subject}</p>}
                            </div>

                            {/* Row 3: Categorized Variable Chips Bar */}
                            <div className="bg-slate-50 border border-slate-200 rounded-xl p-3.5 space-y-2.5">
                                <div className="flex flex-col sm:flex-row gap-2 items-center justify-between">
                                    <div className="flex items-center gap-1.5 text-xs font-bold text-slate-700">
                                        <Sparkles className="w-3.5 h-3.5 text-indigo-600" />
                                        <span>Click to insert placeholder variables into editor:</span>
                                    </div>
                                    <input
                                        type="text"
                                        value={variableSearch}
                                        onChange={(e) => setVariableSearch(e.target.value)}
                                        placeholder="Search variables..."
                                        className="px-2.5 py-1 rounded-md border border-slate-200 text-xs w-full sm:w-48 bg-white"
                                    />
                                </div>

                                {/* Category Filters */}
                                <div className="flex flex-wrap gap-1.5">
                                    {categories.map((cat) => (
                                        <button
                                            key={cat}
                                            type="button"
                                            onClick={() => setActiveCategory(cat)}
                                            className={`px-2.5 py-0.5 rounded-full text-xs font-medium transition-colors ${
                                                activeCategory === cat
                                                    ? 'bg-indigo-600 text-white'
                                                    : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-100'
                                            }`}
                                        >
                                            {cat}
                                        </button>
                                    ))}
                                </div>

                                {/* Variable Badges */}
                                <div className="flex flex-wrap gap-1.5 max-h-24 overflow-y-auto pt-1">
                                    {filteredPlaceholders.map((key) => (
                                        <button
                                            key={key}
                                            type="button"
                                            onClick={() => insertPlaceholder(key)}
                                            className="inline-flex items-center gap-1 px-2 py-1 rounded-md text-xs font-mono font-medium bg-white text-indigo-700 border border-indigo-200 hover:bg-indigo-50 hover:border-indigo-300 transition-colors shadow-2xs"
                                            title={`Insert {{${key}}}`}
                                        >
                                            <span>&#123;&#123;{key}&#125;&#125;</span>
                                            {variableLabels[key] && (
                                                <span className="text-[10px] text-slate-400 font-sans">
                                                    ({variableLabels[key]})
                                                </span>
                                            )}
                                        </button>
                                    ))}
                                </div>
                            </div>

                            {/* Row 4: TinyMCE Rich Text Editor */}
                            <div>
                                <label className="block text-xs font-semibold text-slate-700 uppercase mb-1">
                                    Template Body & Content *
                                </label>
                                <TinyEditor
                                    id="template-body-editor"
                                    value={form.data.body}
                                    onChange={(content) => form.setData('body', content)}
                                    height={420}
                                />
                                {form.errors.body && <p className="text-xs text-rose-500 mt-1">{form.errors.body}</p>}
                            </div>

                            {/* Row 5: Header, Footer, and Signature Images */}
                            <div className="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2">
                                {/* Header Image */}
                                <div className="border border-slate-200 rounded-xl p-3.5 bg-slate-50/50">
                                    <label className="block text-xs font-semibold text-slate-700 uppercase mb-2">
                                        Header Image
                                    </label>
                                    {headerPreview ? (
                                        <div className="relative mb-2 rounded-lg border border-slate-200 overflow-hidden bg-white p-2">
                                            <img src={headerPreview} alt="Header" className="max-h-20 mx-auto object-contain" />
                                            <button
                                                type="button"
                                                onClick={() => {
                                                    setHeaderPreview(null);
                                                    form.setData({ ...form.data, header_image: null, remove_header_image: true });
                                                }}
                                                className="absolute top-1 right-1 p-1 bg-white/90 rounded-full text-slate-400 hover:text-rose-600"
                                            >
                                                <X className="w-3.5 h-3.5" />
                                            </button>
                                        </div>
                                    ) : null}
                                    <input
                                        type="file"
                                        accept="image/*"
                                        onChange={(e) => {
                                            const file = e.target.files?.[0];
                                            if (file) {
                                                form.setData('header_image', file);
                                                setHeaderPreview(URL.createObjectURL(file));
                                            }
                                        }}
                                        className="text-xs text-slate-500 file:mr-2 file:py-1 file:px-2.5 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer"
                                    />
                                </div>

                                {/* Signature Image */}
                                <div className="border border-slate-200 rounded-xl p-3.5 bg-slate-50/50">
                                    <label className="block text-xs font-semibold text-slate-700 uppercase mb-2">
                                        Signature Image
                                    </label>
                                    {signaturePreview ? (
                                        <div className="relative mb-2 rounded-lg border border-slate-200 overflow-hidden bg-white p-2">
                                            <img src={signaturePreview} alt="Signature" className="max-h-20 mx-auto object-contain" />
                                            <button
                                                type="button"
                                                onClick={() => {
                                                    setSignaturePreview(null);
                                                    form.setData({ ...form.data, signature_image: null, remove_signature_image: true });
                                                }}
                                                className="absolute top-1 right-1 p-1 bg-white/90 rounded-full text-slate-400 hover:text-rose-600"
                                            >
                                                <X className="w-3.5 h-3.5" />
                                            </button>
                                        </div>
                                    ) : null}
                                    <input
                                        type="file"
                                        accept="image/*"
                                        onChange={(e) => {
                                            const file = e.target.files?.[0];
                                            if (file) {
                                                form.setData('signature_image', file);
                                                setSignaturePreview(URL.createObjectURL(file));
                                            }
                                        }}
                                        className="text-xs text-slate-500 file:mr-2 file:py-1 file:px-2.5 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer"
                                    />
                                </div>

                                {/* Footer (Text or Image) */}
                                <div className="border border-slate-200 rounded-xl p-3.5 bg-slate-50/50">
                                    <div className="flex items-center justify-between mb-2">
                                        <label className="block text-xs font-semibold text-slate-700 uppercase">
                                            Footer
                                        </label>
                                        <div className="flex items-center gap-2">
                                            <label className="text-xs text-slate-600 flex items-center gap-1 cursor-pointer">
                                                <input
                                                    type="radio"
                                                    value="text"
                                                    checked={form.data.footer_type === 'text'}
                                                    onChange={() => form.setData('footer_type', 'text')}
                                                    className="w-3 h-3 text-indigo-600"
                                                />
                                                Text
                                            </label>
                                            <label className="text-xs text-slate-600 flex items-center gap-1 cursor-pointer">
                                                <input
                                                    type="radio"
                                                    value="image"
                                                    checked={form.data.footer_type === 'image'}
                                                    onChange={() => form.setData('footer_type', 'image')}
                                                    className="w-3 h-3 text-indigo-600"
                                                />
                                                Image
                                            </label>
                                        </div>
                                    </div>

                                    {form.data.footer_type === 'text' ? (
                                        <textarea
                                            rows={2}
                                            value={form.data.footer_text}
                                            onChange={(e) => form.setData('footer_text', e.target.value)}
                                            placeholder="Footer disclaimer or contact notes..."
                                            className="w-full px-2.5 py-1.5 rounded-lg border border-slate-200 text-xs focus:ring-2 focus:ring-indigo-500"
                                        />
                                    ) : (
                                        <div>
                                            {footerPreview ? (
                                                <div className="relative mb-2 rounded-lg border border-slate-200 overflow-hidden bg-white p-2">
                                                    <img src={footerPreview} alt="Footer" className="max-h-16 mx-auto object-contain" />
                                                    <button
                                                        type="button"
                                                        onClick={() => {
                                                            setFooterPreview(null);
                                                            form.setData({ ...form.data, footer_image: null, remove_footer_image: true });
                                                        }}
                                                        className="absolute top-1 right-1 p-1 bg-white/90 rounded-full text-slate-400 hover:text-rose-600"
                                                    >
                                                        <X className="w-3.5 h-3.5" />
                                                    </button>
                                                </div>
                                            ) : null}
                                            <input
                                                type="file"
                                                accept="image/*"
                                                onChange={(e) => {
                                                    const file = e.target.files?.[0];
                                                    if (file) {
                                                        form.setData('footer_image', file);
                                                        setFooterPreview(URL.createObjectURL(file));
                                                    }
                                                }}
                                                className="text-xs text-slate-500 file:mr-2 file:py-1 file:px-2.5 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer"
                                            />
                                        </div>
                                    )}
                                </div>
                            </div>

                            {/* Modal Footer Buttons */}
                            <div className="pt-4 border-t border-slate-200 flex items-center justify-end gap-3">
                                <button
                                    type="button"
                                    onClick={closeModal}
                                    className="px-4 py-2 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 font-medium text-sm transition-colors"
                                >
                                    Cancel
                                </button>
                                <button
                                    type="submit"
                                    disabled={form.processing}
                                    className="px-5 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-sm transition-colors shadow-sm disabled:opacity-50"
                                >
                                    {form.processing ? 'Saving...' : editing ? 'Update Template' : 'Save Template'}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            )}
        </div>
    );
}
