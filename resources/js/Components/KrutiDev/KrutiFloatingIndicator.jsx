import React from 'react';
import { useKrutiDev } from '@/Context/KrutiDevContext';
import { ArrowRightLeft, X } from 'lucide-react';

export default function KrutiFloatingIndicator() {
    const { krutiMode, toggleKrutiMode, setConverterOpen } = useKrutiDev();

    if (!krutiMode) return null;

    return (
        <div className="fixed bottom-4 right-4 z-50 animate-in fade-in slide-in-from-bottom-2 duration-200">
            <div className="flex items-center gap-2 rounded-full border border-teal-500/30 bg-background/90 px-3 py-1.5 text-xs text-foreground shadow-lg backdrop-blur-md dark:border-teal-500/40 dark:bg-gray-900/90">
                <span className="flex h-2 w-2 rounded-full bg-emerald-500 animate-pulse" />
                <span className="font-bold text-teal-600 dark:text-teal-400">अ</span>
                <span className="font-medium text-[11px] text-foreground">Kruti Dev 010 Active</span>
                <span className="text-[10px] text-muted-foreground hidden sm:inline font-mono">(Alt+K)</span>

                <button
                    type="button"
                    onClick={() => setConverterOpen(true)}
                    className="flex items-center gap-1 rounded-full bg-teal-500/10 px-2 py-0.5 text-[11px] font-medium text-teal-700 hover:bg-teal-500/20 dark:text-teal-300 transition-colors"
                    title="Open Converter"
                >
                    <ArrowRightLeft className="h-3 w-3" />
                    <span>Tools</span>
                </button>

                <button
                    type="button"
                    onClick={toggleKrutiMode}
                    className="rounded-full p-0.5 text-muted-foreground hover:bg-accent hover:text-foreground transition-colors"
                    title="Turn off Kruti Dev Mode"
                >
                    <X className="h-3.5 w-3.5" />
                </button>
            </div>
        </div>
    );
}
