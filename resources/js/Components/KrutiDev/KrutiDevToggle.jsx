import React from 'react';
import { useKrutiDev } from '@/Context/KrutiDevContext';
import { Button } from '@/Components/ui/button';
import { ArrowRightLeft } from 'lucide-react';

export default function KrutiDevToggle({ compact = false, className = '' }) {
    const { krutiMode, toggleKrutiMode, setConverterOpen } = useKrutiDev();

    if (compact) {
        return (
            <div className={`inline-flex items-center gap-1 ${className}`}>
                <Button
                    type="button"
                    variant={krutiMode ? 'default' : 'ghost'}
                    size="sm"
                    className={`h-8 gap-1.5 px-2.5 text-xs font-medium transition-all ${
                        krutiMode
                            ? 'bg-teal-600 text-white shadow-sm hover:bg-teal-700 dark:bg-teal-500'
                            : 'glass-pill text-foreground hover:bg-white/40 dark:hover:bg-white/10'
                    }`}
                    onClick={toggleKrutiMode}
                    title="Toggle Kruti Dev 010 Hindi typing (Alt+K)"
                >
                    <span className="font-bold text-sm leading-none">अ</span>
                    <span className="hidden md:inline">Kruti {krutiMode ? 'ON' : 'OFF'}</span>
                </Button>

                <Button
                    type="button"
                    variant="ghost"
                    size="icon"
                    className="h-8 w-8 glass-pill text-muted-foreground hover:text-foreground"
                    onClick={() => setConverterOpen(true)}
                    title="Hindi (Kruti Dev <-> Unicode) Converter & Remington Keyboard"
                >
                    <ArrowRightLeft className="h-3.5 w-3.5" />
                </Button>
            </div>
        );
    }

    return (
        <div className={`inline-flex items-center gap-1.5 rounded-full border border-border/70 bg-background/60 p-1 backdrop-blur-sm shadow-xs ${className}`}>
            <button
                type="button"
                onClick={toggleKrutiMode}
                className={`flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium transition-all ${
                    krutiMode
                        ? 'bg-teal-600 text-white shadow-xs'
                        : 'text-muted-foreground hover:text-foreground hover:bg-accent/50'
                }`}
                title="Toggle Kruti Dev 010 Hindi typing (Alt+K)"
            >
                <span className="flex h-4 w-4 items-center justify-center rounded-full bg-white/20 font-bold text-[11px] leading-none">
                    अ
                </span>
                <span>Hindi (Kruti Dev): {krutiMode ? 'ON' : 'OFF'}</span>
                {krutiMode && <span className="h-1.5 w-1.5 rounded-full bg-emerald-300 animate-pulse" />}
            </button>

            <button
                type="button"
                onClick={() => setConverterOpen(true)}
                className="flex items-center gap-1 rounded-full px-2 py-1 text-xs text-muted-foreground hover:text-foreground hover:bg-accent/60 transition-colors"
                title="Open Hindi Converter (Unicode <-> Kruti Dev)"
            >
                <ArrowRightLeft className="h-3 w-3 text-teal-600 dark:text-teal-400" />
                <span className="text-[11px]">Tools</span>
            </button>
        </div>
    );
}
