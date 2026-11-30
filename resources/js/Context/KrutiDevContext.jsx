import React, { createContext, useContext, useEffect, useState, useRef, useCallback } from 'react';
import { toast } from '@/lib/toaster';

const KrutiDevContext = createContext({
    krutiMode: false,
    toggleKrutiMode: () => {},
    setKrutiMode: () => {},
    converterOpen: false,
    setConverterOpen: () => {},
    activeFieldRef: { current: null },
    insertTextAtCursor: () => {},
});

export function KrutiDevProvider({ children }) {
    const [krutiMode, setKrutiModeState] = useState(() => {
        try {
            return localStorage.getItem('kruti_dev_mode') === 'true';
        } catch {
            return false;
        }
    });

    const [converterOpen, setConverterOpen] = useState(false);
    const activeFieldRef = useRef(null);

    // Apply or remove kruti-mode-active class on root html
    useEffect(() => {
        try {
            if (krutiMode) {
                document.documentElement.classList.add('kruti-mode-active');
                localStorage.setItem('kruti_dev_mode', 'true');
            } else {
                document.documentElement.classList.remove('kruti-mode-active');
                localStorage.setItem('kruti_dev_mode', 'false');
            }
        } catch {}
    }, [krutiMode]);

    // Track last focused input or textarea
    useEffect(() => {
        const handleFocus = (e) => {
            const target = e.target;
            if (
                target &&
                (target.tagName === 'INPUT' ||
                    target.tagName === 'TEXTAREA' ||
                    target.getAttribute('contenteditable') === 'true')
            ) {
                activeFieldRef.current = target;
            }
        };

        document.addEventListener('focusin', handleFocus);
        return () => document.removeEventListener('focusin', handleFocus);
    }, []);

    const toggleKrutiMode = useCallback(() => {
        setKrutiModeState((prev) => {
            const next = !prev;
            if (next) {
                toast.success('Hindi (Kruti Dev 010) Typing: ON', {
                    description: 'Inputs will now type and render in Kruti Dev Hindi. Press Alt+K to toggle anytime.',
                });
            } else {
                toast.info('English Typing: ON', {
                    description: 'Switched back to standard font (Alt+K to re-enable Hindi).',
                });
            }
            return next;
        });
    }, []);

    const setKrutiMode = useCallback((val) => {
        setKrutiModeState(Boolean(val));
    }, []);

    // Global keyboard shortcut: Alt+K toggles Kruti Dev typing
    useEffect(() => {
        const handleKeyDown = (e) => {
            // Check for Alt+K or Alt+Shift+K
            if (e.altKey && (e.key === 'k' || e.key === 'K')) {
                e.preventDefault();
                toggleKrutiMode();
            }
        };

        window.addEventListener('keydown', handleKeyDown);
        return () => window.removeEventListener('keydown', handleKeyDown);
    }, [toggleKrutiMode]);

    // Insert text into the last focused field
    const insertTextAtCursor = useCallback((text) => {
        const el = activeFieldRef.current;
        if (!el || !text) return false;

        try {
            if (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA') {
                const start = el.selectionStart ?? el.value.length;
                const end = el.selectionEnd ?? el.value.length;
                const currentVal = el.value || '';
                const updatedVal = currentVal.substring(0, start) + text + currentVal.substring(end);
                
                // Trigger React onChange via native setter
                const nativeInputValueSetter = Object.getOwnPropertyDescriptor(
                    el.tagName === 'TEXTAREA' ? window.HTMLTextAreaElement.prototype : window.HTMLInputElement.prototype,
                    'value',
                )?.set;

                if (nativeInputValueSetter) {
                    nativeInputValueSetter.call(el, updatedVal);
                } else {
                    el.value = updatedVal;
                }

                el.dispatchEvent(new Event('input', { bubbles: true }));
                el.dispatchEvent(new Event('change', { bubbles: true }));

                // Restore cursor position
                el.focus();
                const newCursor = start + text.length;
                el.setSelectionRange(newCursor, newCursor);
                return true;
            }
        } catch (err) {
            console.error('Failed to insert text at cursor:', err);
        }

        return false;
    }, []);

    return (
        <KrutiDevContext.Provider
            value={{
                krutiMode,
                toggleKrutiMode,
                setKrutiMode,
                converterOpen,
                setConverterOpen,
                activeFieldRef,
                insertTextAtCursor,
            }}
        >
            {children}
        </KrutiDevContext.Provider>
    );
}

export function useKrutiDev() {
    return useContext(KrutiDevContext);
}

export default KrutiDevContext;
