{{--
  Meeting Name Generator — client-side Alpine.js. No server round-trip.
--}}
<div
    x-data="meetingNameGenerator()"
    x-init="initFromUrl()"
    x-cloak
    class="tool-meeting-name-generator space-y-6"
>
    <div>
        <p class="text-xs font-semibold tracking-wide text-gray-500 uppercase">Meeting name generator</p>
        <p class="mt-1 text-sm text-gray-600">Calendar titles from “actually fine” to “who approved this?”</p>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm space-y-5">
        <div>
            <label for="mng-topic" class="block text-sm font-medium text-gray-700 mb-1">Topic (optional)</label>
            <input
                type="text"
                id="mng-topic"
                x-model="topic"
                @input.debounce.400ms="syncUrl()"
                class="block w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                placeholder="e.g. Q3 hiring plan, infra migration, design review"
            />
            <p class="mt-1.5 text-xs text-gray-500">Leave blank for random themes — still funnier than “Meeting”.</p>
        </div>

        <div>
            <p class="block text-sm font-medium text-gray-700 mb-2">Style</p>
            <div class="flex flex-wrap gap-2">
                <template x-for="opt in styleOptions" :key="opt.value">
                    <button
                        type="button"
                        @click="style = opt.value; syncUrl()"
                        class="mng-style-pill px-3 py-1.5 rounded-full text-xs font-semibold border transition-colors"
                        :class="style === opt.value ? 'mng-style-pill--on' : 'mng-style-pill--off'"
                        x-text="opt.label"
                    ></button>
                </template>
            </div>
            <p class="mt-2 text-xs text-gray-500" x-text="styleHint()"></p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <label class="flex items-start gap-3 cursor-pointer rounded-lg border border-gray-200 p-3 hover:bg-gray-50">
                <input type="checkbox" x-model="useAcronyms" @change="syncUrl()" class="mt-1 rounded border-gray-300 text-primary-600 focus:ring-primary-500" />
                <span>
                    <span class="block text-sm font-medium text-gray-800">Acronym spice</span>
                    <span class="block text-xs text-gray-500 mt-0.5">Sprinkle ARR, OKR, RACI, QBR where it almost makes sense.</span>
                </span>
            </label>
            <label class="flex items-start gap-3 cursor-pointer rounded-lg border border-gray-200 p-3 hover:bg-gray-50">
                <input type="checkbox" x-model="synergyMode" @change="syncUrl()" class="mt-1 rounded border-gray-300 text-primary-600 focus:ring-primary-500" />
                <span>
                    <span class="block text-sm font-medium text-gray-800">Synergy mode</span>
                    <span class="block text-xs text-gray-500 mt-0.5">Extra “alignment”, “enablement”, and “holistic” seasoning.</span>
                </span>
            </label>
            <label class="flex items-start gap-3 cursor-pointer rounded-lg border border-gray-200 p-3 hover:bg-gray-50 sm:col-span-2">
                <input type="checkbox" x-model="calendarCliches" @change="syncUrl()" class="mt-1 rounded border-gray-300 text-primary-600 focus:ring-primary-500" />
                <span>
                    <span class="block text-sm font-medium text-gray-800">Calendar clichés</span>
                    <span class="block text-xs text-gray-500 mt-0.5">“Touch base”, “circle back”, “quick sync” — the greatest hits.</span>
                </span>
            </label>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-end gap-3 pt-2 border-t border-dashed border-gray-200">
            <div class="sm:w-40">
                <label for="mng-count" class="block text-sm font-medium text-gray-700 mb-1">How many</label>
                <select
                    id="mng-count"
                    x-model.number="count"
                    @change="syncUrl()"
                    class="mng-count-select block w-full h-10 border border-gray-300 rounded-lg px-3 text-sm text-gray-900 bg-white focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                >
                    <option :value="6">6 titles</option>
                    <option :value="10">10 titles</option>
                    <option :value="14">14 titles</option>
                </select>
            </div>
            <div class="sm:pb-0">
                <label class="hidden sm:block text-sm font-medium text-transparent mb-1 select-none pointer-events-none" aria-hidden="true">&nbsp;</label>
                <button
                    type="button"
                    @click="generate()"
                    class="mng-generate-btn inline-flex h-10 items-center justify-center rounded-lg border border-primary-700 bg-primary-600 px-4 text-sm font-semibold text-white hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2"
                >
                    Generate
                </button>
            </div>
        </div>
    </div>

    <div x-show="titles.length" class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <h2 class="text-sm font-semibold text-gray-900">Your titles</h2>
            <button
                type="button"
                @click="copyAll()"
                class="text-sm font-medium text-primary-600 hover:text-primary-700"
                x-text="copiedAll ? 'Copied all!' : 'Copy all'"
            ></button>
        </div>
        <ul class="divide-y divide-gray-100 border border-gray-100 rounded-lg overflow-hidden">
            <template x-for="(t, i) in titles" :key="i">
                <li class="flex items-start gap-3 p-3 bg-gray-50/50 hover:bg-gray-50">
                    <span class="text-sm text-gray-900 flex-1 min-w-0" x-text="t"></span>
                    <button
                        type="button"
                        @click="copyOne(i, t)"
                        class="shrink-0 text-xs font-medium text-primary-600 hover:text-primary-700"
                        x-text="copiedIdx === i ? 'Copied!' : 'Copy'"
                    ></button>
                </li>
            </template>
        </ul>
    </div>

    <div class="rounded-lg border border-blue-200 bg-blue-50 p-4 text-sm text-blue-900">
        <p class="font-medium">Pro tip</p>
        <p class="mt-1 text-blue-800/90">Bookmark or share this page with <code class="text-xs bg-blue-100 px-1 rounded">?topic=…&amp;style=…</code> in the URL — your toggles and topic sync to the query string.</p>
    </div>

    @push('styles')
    <style>
        /* Beat global / form plugin button styles so selected pill label stays readable */
        .tool-meeting-name-generator .mng-style-pill--off {
            background-color: #fff !important;
            color: #374151 !important;
            border-color: #d1d5db !important;
        }
        .tool-meeting-name-generator .mng-style-pill--off:hover {
            background-color: #f9fafb !important;
            border-color: #9ca3af !important;
        }
        .tool-meeting-name-generator .mng-style-pill--on {
            background-color: #e0f2fe !important;
            color: #111827 !important;
            border-color: #0284c7 !important;
            box-shadow: 0 0 0 2px rgba(14, 165, 233, 0.35);
        }
        .tool-meeting-name-generator .mng-generate-btn {
            height: 2.5rem !important;
            min-height: 2.5rem !important;
            padding-top: 0 !important;
            padding-bottom: 0 !important;
            line-height: 1.25rem !important;
        }
        .tool-meeting-name-generator .mng-count-select {
            height: 2.5rem !important;
            min-height: 2.5rem !important;
        }
    </style>
    @endpush

    @push('scripts')
    <script>
        function meetingNameGenerator() {
            const GENERIC_TOPICS = [
                'roadmap', 'hiring', 'onboarding', 'infra', 'design', 'sales pipeline',
                'customer feedback', 'security review', 'budget', 'sprint planning', 'retro',
                'content calendar', 'partner launch', 'data quality', 'support load',
            ];
            const DAYS = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
            const ADJ_OPAQUE = [
                'strategic', 'cross-functional', 'high-level', 'tactical', 'operational',
                'incremental', 'foundational', 'north-star', 'end-to-end', 'multi-threaded',
            ];
            const NOUN_OPAQUE = [
                'velocity', 'cadence', 'alignment', 'readout', 'trajectory', 'narrative',
                'surface area', 'leverage', 'capacity', 'bandwidth', 'runway', 'footprint',
                'momentum', 'signal', 'drill-down', 'enablement', 'outcomes',
            ];
            const STAKE = [
                'Leadership', 'Exec', 'Stakeholder', 'Cross-org', 'GTM', 'Product–Eng',
                'Customer', 'Partner', 'Board', 'Steering committee',
            ];
            const ABSURD_A = [
                'synergistic', 'meta-', 'hyper-', 'omni-', 'quantum', 'agile-adjacent',
                'paradigm', 'holistic', 'ecosystem', 'narrative', 'empathy-forward',
            ];
            const ABSURD_B = [
                'resonance', 'realities', 'harmonization', 'cascade', 'jam session',
                'thought shower', 'idea gym', 'value surf', 'alignment vortex',
                'outcome lattice', 'culture moment', 'brave space',
            ];
            const CLICHE = [
                'Quick sync', 'Touch base', 'Circle back', 'Level set', 'Brainstorm',
                'Parking lot', 'Deep dive', 'Working session', 'Check-in',
            ];
            const SYN_WORDS = [
                'alignment', 'synergy', 'enablement', 'holistic', 'stakeholder-centric',
                'value-add', 'north-star', 'operating rhythm',
            ];
            const ACRONYMS = ['OKR', 'QBR', 'RACI', 'ARR', 'NPS', 'SLA', 'KPI', 'MVP', 'ROI', 'EBITDA'];

            function pick(arr) {
                return arr[Math.floor(Math.random() * arr.length)];
            }
            function maybe(fn, p) {
                return Math.random() < p ? fn() : '';
            }
            function titleCase(s) {
                return s.replace(/\b\w/g, (c) => c.toUpperCase());
            }

            function effectiveTopic(topic) {
                const t = (topic || '').trim();
                return t || pick(GENERIC_TOPICS);
            }

            function suffixAcronym(use) {
                if (!use || Math.random() > 0.45) return '';
                return ' (' + pick(ACRONYMS) + ' lens)';
            }

            function prefixCliche(use) {
                if (!use || Math.random() > 0.4) return '';
                return pick(CLICHE) + ': ';
            }

            function injectSynergy(s, use) {
                if (!use || Math.random() > 0.35) return s;
                const w = pick(SYN_WORDS);
                if (Math.random() < 0.5) return s + ' — ' + w + ' focus';
                return w + ' — ' + s;
            }

            function genSensible(topic, opts) {
                const t = effectiveTopic(topic);
                const p = prefixCliche(opts.calendarCliches);
                const patterns = [
                    () => p + titleCase(t) + ' — quick sync',
                    () => p + 'Weekly ' + t + ' check-in',
                    () => p + titleCase(t) + ' stand-up',
                    () => p + '30 min: ' + t,
                    () => p + titleCase(t) + ' — ' + pick(DAYS),
                    () => p + 'Team update: ' + t,
                    () => p + 'Discussion: ' + t,
                ];
                let s = pick(patterns)();
                s += suffixAcronym(opts.useAcronyms);
                return injectSynergy(s, opts.synergyMode);
            }

            function genMiddle(topic, opts) {
                const t = effectiveTopic(topic);
                const p = prefixCliche(opts.calendarCliches);
                const buzz = pick(NOUN_OPAQUE);
                const patterns = [
                    () => p + titleCase(t) + ' — ' + buzz + ' readout',
                    () => p + titleCase(t) + ' working session (' + pick(ADJ_OPAQUE) + ' view)',
                    () => p + 'Alignment on ' + t + ' — ' + pick(['30m', '45m', '1h']),
                    () => p + titleCase(t) + ' / ' + pick(STAKE).toLowerCase() + ' touchpoint',
                    () => p + 'Prep: ' + t + ' (' + buzz + ')',
                ];
                let s = pick(patterns)();
                s += suffixAcronym(opts.useAcronyms);
                return injectSynergy(s, opts.synergyMode);
            }

            /** Classic calendar absurdity: "Alignment Sync on Synergistic Roadmap Realities" */
            function genAlignmentSync(topic, opts) {
                const t = effectiveTopic(topic);
                const p = prefixCliche(opts.calendarCliches);
                const openers = [
                    () => 'Alignment Sync on Synergistic ' + titleCase(t) + ' Realities',
                    () => 'Stakeholder Session on Holistic ' + titleCase(t) + ' Trajectories',
                    () => 'Strategic Deep Dive on Cross-functional ' + titleCase(t) + ' Surfaces',
                    () => 'Executive Sync on North-star ' + titleCase(t) + ' Outcomes',
                    () => 'Cross-org Roundtable on Agile-adjacent ' + titleCase(t) + ' Moments',
                    () => pick(STAKE) + ' Sync on Synergistic ' + titleCase(t) + ' ' + pick(['Realities', 'Narratives', 'Surfaces']),
                ];
                let s = p + pick(openers)();
                s += suffixAcronym(opts.useAcronyms);
                return injectSynergy(s, opts.synergyMode);
            }

            function genOpaque(topic, opts) {
                const t = effectiveTopic(topic);
                const p = prefixCliche(opts.calendarCliches);
                const a = pick(ADJ_OPAQUE);
                const n1 = pick(NOUN_OPAQUE);
                const n2 = pick(NOUN_OPAQUE);
                const patterns = [
                    () => genAlignmentSync(topic, opts),
                    () => p + pick(STAKE) + ' alignment: ' + t + ' ' + n1,
                    () => p + 'Cross-functional ' + a + ' session — ' + t + ' trajectory',
                    () => p + 'Operating review: ' + t + ' / ' + n1 + ' & ' + n2,
                    () => p + 'Deep dive: ' + t + ' — ' + n1 + ' considerations',
                    () => p + 'QBR prep thread: ' + t + ' (' + n1 + ')',
                    () => p + 'SteerCo readout — ' + t + ': ' + n2,
                    () => p + 'Workstream sync: ' + t + ' enablement',
                ];
                let s = pick(patterns)();
                s += suffixAcronym(opts.useAcronyms);
                return injectSynergy(s, opts.synergyMode);
            }

            function genAbsurd(topic, opts) {
                const t = effectiveTopic(topic);
                const p = prefixCliche(opts.calendarCliches);
                const a = pick(ABSURD_A).replace(/-$/, '');
                const b = pick(ABSURD_B);
                const c = pick(ABSURD_B);
                const patterns = [
                    () => p + titleCase(t) + ' — ' + a + ' ' + b + ' roundtable',
                    () => p + 'The ' + titleCase(t) + ' ' + b + ' (virtual)',
                    () => p + 'Meta-' + t + ' leverage cascade on ' + c,
                    () => p + 'Synergistic ' + t + ' harmonization jam',
                    () => p + 'Brave-space workshop: ' + t + ' × ' + b,
                    () => p + 'Omnichannel ' + t + ' empathy moment — ' + c,
                    () => p + titleCase(t) + ' thought shower (no wrong answers*)',
                    () => p + 'Quantum ' + t + ' alignment vortex (hold tight)',
                ];
                let s = pick(patterns)();
                s += suffixAcronym(opts.useAcronyms);
                return injectSynergy(s, opts.synergyMode);
            }

            const LEVELS = ['sensible', 'middle', 'opaque', 'absurd'];

            function oneTitle(style, topic, opts) {
                let level = style;
                if (style === 'mix') level = pick(LEVELS);
                switch (level) {
                    case 'sensible': return genSensible(topic, opts);
                    case 'middle': return genMiddle(topic, opts);
                    case 'opaque': return genOpaque(topic, opts);
                    case 'absurd': return genAbsurd(topic, opts);
                    default: return genSensible(topic, opts);
                }
            }

            return {
                topic: '',
                style: 'mix',
                styleOptions: [
                    { value: 'sensible', label: 'Sensible' },
                    { value: 'middle', label: 'Middle' },
                    { value: 'opaque', label: 'Opaque' },
                    { value: 'absurd', label: 'Absurd' },
                    { value: 'mix', label: 'Mix' },
                ],
                useAcronyms: false,
                synergyMode: false,
                calendarCliches: false,
                count: 6,
                titles: [],
                copiedIdx: null,
                copiedAll: false,

                styleHint() {
                    const h = {
                        sensible: 'Plain calendar English. Safe for your manager.',
                        middle: 'A hint of corporate — still plausible.',
                        opaque: 'Full stakeholder bingo. Belongs in a deck.',
                        absurd: 'Word-salad energy. Use at your own risk.',
                        mix: 'Each line picks a random style — chaos mode.',
                    };
                    return h[this.style] || '';
                },

                initFromUrl() {
                    const p = new URLSearchParams(window.location.search);
                    const t = p.get('topic');
                    if (t) this.topic = decodeURIComponent(t.replace(/\+/g, ' '));
                    const st = p.get('style');
                    if (st && this.styleOptions.some((o) => o.value === st)) this.style = st;
                    if (p.get('ac') === '1') this.useAcronyms = true;
                    if (p.get('sy') === '1') this.synergyMode = true;
                    if (p.get('cl') === '1') this.calendarCliches = true;
                    const c = parseInt(p.get('n') || '', 10);
                    if ([6, 10, 14].includes(c)) this.count = c;
                },

                syncUrl() {
                    const u = new URL(window.location.href);
                    const p = u.searchParams;
                    if (this.topic.trim()) p.set('topic', this.topic.trim());
                    else p.delete('topic');
                    p.set('style', this.style);
                    this.useAcronyms ? p.set('ac', '1') : p.delete('ac');
                    this.synergyMode ? p.set('sy', '1') : p.delete('sy');
                    this.calendarCliches ? p.set('cl', '1') : p.delete('cl');
                    p.set('n', String(this.count));
                    window.history.replaceState({}, '', u.pathname + u.search);
                },

                generate() {
                    this.copiedIdx = null;
                    this.copiedAll = false;
                    const opts = {
                        useAcronyms: this.useAcronyms,
                        synergyMode: this.synergyMode,
                        calendarCliches: this.calendarCliches,
                    };
                    const out = [];
                    const seen = new Set();
                    let guard = 0;
                    while (out.length < this.count && guard < this.count * 25) {
                        guard++;
                        const s = oneTitle(this.style, this.topic, opts);
                        if (!seen.has(s)) {
                            seen.add(s);
                            out.push(s);
                        }
                    }
                    this.titles = out;
                    this.syncUrl();
                },

                async copyOne(i, text) {
                    try {
                        await navigator.clipboard.writeText(text);
                        this.copiedIdx = i;
                        this.copiedAll = false;
                        setTimeout(() => { if (this.copiedIdx === i) this.copiedIdx = null; }, 2000);
                    } catch (e) {}
                },

                async copyAll() {
                    if (!this.titles.length) return;
                    try {
                        await navigator.clipboard.writeText(this.titles.join('\n'));
                        this.copiedAll = true;
                        this.copiedIdx = null;
                        setTimeout(() => { this.copiedAll = false; }, 2000);
                    } catch (e) {}
                },
            };
        }
    </script>
    @endpush
</div>
