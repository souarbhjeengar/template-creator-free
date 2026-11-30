import React, { useState } from 'react';
import { useKrutiDev } from '@/Context/KrutiDevContext';
import { unicodeToKruti, krutiToUnicode, REMINGTON_KEY_MAP } from '@/lib/krutiDevConverter';
import { Button } from '@/Components/ui/button';
import { Textarea } from '@/Components/ui/textarea';
import { Input } from '@/Components/ui/input';
import { Label } from '@/Components/ui/label';
import FormModal from '@/Components/Admin/FormModal';
import { toast } from '@/lib/toaster';
import { Copy, Check, ArrowRightLeft, Keyboard, Sparkles, PlusCircle } from 'lucide-react';

export default function KrutiConverterModal() {
    const { converterOpen, setConverterOpen, krutiMode, toggleKrutiMode, insertTextAtCursor } = useKrutiDev();

    const [activeTab, setActiveTab] = useState('uni2kru'); // 'uni2kru' | 'kru2uni' | 'guide'

    // Tab 1: Unicode to Kruti Dev
    const [unicodeInput, setUnicodeInput] = useState('');
    const krutiOutput = unicodeToKruti(unicodeInput);

    // Tab 2: Kruti Dev to Unicode
    const [krutiInput, setKrutiInput] = useState('');
    const unicodeOutput = krutiToUnicode(krutiInput);

    // Practice Pad
    const [practiceText, setPracticeText] = useState('');

    const [copied, setCopied] = useState(false);

    const handleCopy = (text, label) => {
        if (!text) return;
        navigator.clipboard.writeText(text);
        setCopied(true);
        toast.success(`Copied ${label} to clipboard!`);
        setTimeout(() => setCopied(false), 2000);
    };

    const handleInsert = (text) => {
        if (!text) return;
        const success = insertTextAtCursor(text);
        if (success) {
            toast.success('Inserted into active field!');
            setConverterOpen(false);
        } else {
            handleCopy(text, 'text');
            toast.info('No active field found. Text copied to clipboard instead.');
        }
    };

    return (
        <FormModal
            open={converterOpen}
            onOpenChange={setConverterOpen}
            title="Hindi (Kruti Dev 010) Tools & Converter"
            description="Type, convert, and test Kruti Dev 010 Remington Hindi anywhere across the portal."
            size="2xl"
        >
            <div className="space-y-4">
                {/* Header status & quick mode toggle */}
                <div className="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-teal-500/20 bg-teal-50/50 p-3 dark:border-teal-500/30 dark:bg-teal-950/20">
                    <div className="flex items-center gap-2">
                        <span className="flex h-8 w-8 items-center justify-center rounded-lg bg-teal-600/10 text-teal-600 font-bold dark:bg-teal-600/20 dark:text-teal-400">
                            अ
                        </span>
                        <div>
                            <p className="text-xs font-semibold text-foreground">
                                Global Kruti Dev Typing Mode:{' '}
                                <span className={krutiMode ? 'text-emerald-600 dark:text-emerald-400 font-bold' : 'text-muted-foreground'}>
                                    {krutiMode ? 'ON (Active)' : 'OFF'}
                                </span>
                            </p>
                            <p className="text-[11px] text-muted-foreground">
                                Shortcut: <kbd className="rounded border px-1 py-0.5 font-mono text-[10px] bg-background">Alt+K</kbd> toggles typing mode anywhere.
                            </p>
                        </div>
                    </div>

                    <Button
                        type="button"
                        size="sm"
                        variant={krutiMode ? 'default' : 'outline'}
                        className="h-8 gap-1.5 text-xs font-medium"
                        onClick={toggleKrutiMode}
                    >
                        {krutiMode ? 'Turn OFF Kruti Mode' : 'Turn ON Kruti Mode'}
                    </Button>
                </div>

                {/* Tab Navigation */}
                <div className="flex rounded-lg border border-border/70 bg-muted/30 p-1 text-xs">
                    <button
                        type="button"
                        onClick={() => setActiveTab('uni2kru')}
                        className={`flex-1 rounded-md py-1.5 font-medium transition-colors ${
                            activeTab === 'uni2kru'
                                ? 'bg-background shadow-sm text-foreground'
                                : 'text-muted-foreground hover:text-foreground'
                        }`}
                    >
                        Unicode ➔ Kruti Dev 010
                    </button>
                    <button
                        type="button"
                        onClick={() => setActiveTab('kru2uni')}
                        className={`flex-1 rounded-md py-1.5 font-medium transition-colors ${
                            activeTab === 'kru2uni'
                                ? 'bg-background shadow-sm text-foreground'
                                : 'text-muted-foreground hover:text-foreground'
                        }`}
                    >
                        Kruti Dev 010 ➔ Unicode
                    </button>
                    <button
                        type="button"
                        onClick={() => setActiveTab('guide')}
                        className={`flex-1 rounded-md py-1.5 font-medium transition-colors ${
                            activeTab === 'guide'
                                ? 'bg-background shadow-sm text-foreground'
                                : 'text-muted-foreground hover:text-foreground'
                        }`}
                    >
                        Remington Keyboard & Practice
                    </button>
                </div>

                {/* Tab 1: Unicode to Kruti Dev */}
                {activeTab === 'uni2kru' && (
                    <div className="space-y-3">
                        <div className="space-y-1.5">
                            <Label className="text-xs font-semibold">1. Paste or type Unicode Hindi (Mangal / Google Input)</Label>
                            <Textarea
                                rows={3}
                                value={unicodeInput}
                                onChange={(e) => setUnicodeInput(e.target.value)}
                                placeholder="यहाँ यूनिकोड हिंदी टाइप या पेस्ट करें (उदा. आवेदक का नाम, शाखा प्रबंधक, भारतीय स्टेट बैंक...)"
                                className="text-sm font-sans"
                            />
                        </div>

                        <div className="space-y-1.5">
                            <div className="flex items-center justify-between">
                                <Label className="text-xs font-semibold">2. Converted Kruti Dev 010 Output</Label>
                                <div className="flex items-center gap-2">
                                    <Button
                                        type="button"
                                        size="sm"
                                        variant="outline"
                                        className="h-7 gap-1 text-[11px]"
                                        onClick={() => handleCopy(krutiOutput, 'Kruti Dev')}
                                        disabled={!krutiOutput}
                                    >
                                        {copied ? <Check className="h-3 w-3 text-emerald-600" /> : <Copy className="h-3 w-3" />}
                                        Copy Kruti Text
                                    </Button>
                                    <Button
                                        type="button"
                                        size="sm"
                                        className="h-7 gap-1 text-[11px]"
                                        onClick={() => handleInsert(krutiOutput)}
                                        disabled={!krutiOutput}
                                    >
                                        <PlusCircle className="h-3 w-3" />
                                        Insert into Field
                                    </Button>
                                </div>
                            </div>

                            {/* Rendered visual preview in Kruti Dev font */}
                            <div className="rounded-lg border border-border/70 bg-card p-3 shadow-inner">
                                <p className="text-[11px] font-medium text-muted-foreground pb-1">Visual Preview (Kruti Dev 010):</p>
                                <div className="min-h-[50px] font-kruti text-base leading-relaxed text-foreground select-text whitespace-pre-wrap">
                                    {krutiOutput || <span className="font-sans text-xs text-muted-foreground italic">Result will render here...</span>}
                                </div>
                                <div className="mt-2 pt-2 border-t border-border/40 flex items-center justify-between text-[11px] text-muted-foreground font-mono">
                                    <span className="truncate">Raw Remington string: {krutiOutput || '—'}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                )}

                {/* Tab 2: Kruti Dev to Unicode */}
                {activeTab === 'kru2uni' && (
                    <div className="space-y-3">
                        <div className="space-y-1.5">
                            <Label className="text-xs font-semibold">1. Paste or type Kruti Dev 010 Remington text</Label>
                            <Textarea
                                rows={3}
                                value={krutiInput}
                                onChange={(e) => setKrutiInput(e.target.value)}
                                placeholder="Type or paste Kruti Dev text (e.g. vkosnd dk uke % iadt eh.kk, Hkkjrh; LVsV cSad...)"
                                className="text-sm font-kruti"
                            />
                        </div>

                        <div className="space-y-1.5">
                            <div className="flex items-center justify-between">
                                <Label className="text-xs font-semibold">2. Converted Unicode Hindi Output</Label>
                                <div className="flex items-center gap-2">
                                    <Button
                                        type="button"
                                        size="sm"
                                        variant="outline"
                                        className="h-7 gap-1 text-[11px]"
                                        onClick={() => handleCopy(unicodeOutput, 'Unicode Hindi')}
                                        disabled={!unicodeOutput}
                                    >
                                        {copied ? <Check className="h-3 w-3 text-emerald-600" /> : <Copy className="h-3 w-3" />}
                                        Copy Unicode
                                    </Button>
                                    <Button
                                        type="button"
                                        size="sm"
                                        className="h-7 gap-1 text-[11px]"
                                        onClick={() => handleInsert(unicodeOutput)}
                                        disabled={!unicodeOutput}
                                    >
                                        <PlusCircle className="h-3 w-3" />
                                        Insert into Field
                                    </Button>
                                </div>
                            </div>

                            <div className="rounded-lg border border-border/70 bg-card p-3 shadow-inner">
                                <div className="min-h-[50px] font-sans text-base leading-relaxed text-foreground select-text whitespace-pre-wrap">
                                    {unicodeOutput || <span className="text-xs text-muted-foreground italic">Converted Unicode Hindi will appear here...</span>}
                                </div>
                            </div>
                        </div>
                    </div>
                )}

                {/* Tab 3: Remington Keyboard Reference & Practice Pad */}
                {activeTab === 'guide' && (
                    <div className="space-y-3">
                        <div className="space-y-1.5">
                            <Label className="text-xs font-semibold">Kruti Dev 010 Practice Pad (Type in Hindi)</Label>
                            <Textarea
                                rows={3}
                                value={practiceText}
                                onChange={(e) => setPracticeText(e.target.value)}
                                placeholder="Type with your keyboard to practice Kruti Dev Remington Hindi (e.g. press 'd' for क, 'k' for ा, 'j' for र)..."
                                className="font-kruti text-base"
                            />
                        </div>

                        <div className="space-y-1.5">
                            <Label className="text-xs font-semibold">Common Remington Keyboard Layout Keys</Label>
                            <div className="flex max-h-48 flex-wrap gap-1.5 overflow-y-auto rounded-lg border border-border/70 bg-muted/20 p-2.5">
                                {REMINGTON_KEY_MAP.map((item) => (
                                    <button
                                        key={item.key}
                                        type="button"
                                        onClick={() => setPracticeText((prev) => prev + item.key)}
                                        className="inline-flex items-center gap-1 rounded-md border border-border/60 bg-background/80 px-2 py-1 text-xs hover:bg-accent transition-colors shadow-xs"
                                        title={`Key: ${item.key} produces ${item.char}`}
                                    >
                                        <span className="font-mono text-muted-foreground text-[10px] font-bold">[{item.key}]</span>
                                        <span className="font-kruti font-semibold text-foreground text-sm">{item.key}</span>
                                        <span className="text-muted-foreground text-[10px]">({item.char})</span>
                                    </button>
                                ))}
                            </div>
                        </div>
                    </div>
                )}

                <div className="flex justify-end pt-2 border-t border-border/50">
                    <Button
                        type="button"
                        variant="outline"
                        size="sm"
                        onClick={() => setConverterOpen(false)}
                    >
                        Close
                    </Button>
                </div>
            </div>
        </FormModal>
    );
}
