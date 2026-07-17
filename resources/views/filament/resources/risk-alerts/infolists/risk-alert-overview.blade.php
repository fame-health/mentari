@php
    $student = $record->user;
    $screening = $record->screeningResult;
    $school = $student?->school?->name ?? 'Sekolah belum diisi';
    $classroom = $student?->classroom?->name
        ? 'Kelas '.$student->classroom->name
        : ($student?->level ? 'Kelas '.$student->level : 'Kelas belum diisi');

    $levelMeta = match ($record->level) {
        'urgent' => [
            'label' => 'Urgent',
            'tone' => 'danger',
            'icon' => 'heroicon-o-exclamation-triangle',
            'summary' => 'Butuh tindak lanjut cepat dari admin atau konselor.',
        ],
        'attention' => [
            'label' => 'Perlu Perhatian',
            'tone' => 'warning',
            'icon' => 'heroicon-o-eye',
            'summary' => 'Perlu dipantau dan ditindaklanjuti secara terjadwal.',
        ],
        default => [
            'label' => 'Stabil',
            'tone' => 'success',
            'icon' => 'heroicon-o-check-circle',
            'summary' => 'Risiko relatif stabil, tetap simpan catatan pemantauan.',
        ],
    };

    $statusMeta = $record->dismissed_at
        ? [
            'label' => 'Telah Dibaca',
            'tone' => 'success',
            'icon' => 'heroicon-o-check-circle',
            'description' => 'Ditandai pada '.$record->dismissed_at->translatedFormat('d M Y, H:i'),
        ]
        : [
            'label' => 'Belum Dibaca',
            'tone' => 'warning',
            'icon' => 'heroicon-o-envelope',
            'description' => 'Masih menunggu validasi admin.',
        ];

    $severityLabels = [
        'normal' => 'Normal',
        'mild' => 'Ringan',
        'moderate' => 'Sedang',
        'severe' => 'Berat',
        'extremely_severe' => 'Sangat berat',
    ];

    $screeningTotal = $screening
        ? $screening->depression_score + $screening->anxiety_score + $screening->stress_score
        : null;

    $screeningMetrics = $screening
        ? [
            [
                'label' => 'Depresi',
                'score' => $screening->depression_score,
                'severity' => $severityLabels[$screening->depression_severity] ?? $screening->depression_severity,
                'tone' => 'rose',
            ],
            [
                'label' => 'Kecemasan',
                'score' => $screening->anxiety_score,
                'severity' => $severityLabels[$screening->anxiety_severity] ?? $screening->anxiety_severity,
                'tone' => 'amber',
            ],
            [
                'label' => 'Stres',
                'score' => $screening->stress_score,
                'severity' => $severityLabels[$screening->stress_severity] ?? $screening->stress_severity,
                'tone' => 'sky',
            ],
        ]
        : [];

    $createdAt = $record->created_at?->translatedFormat('d M Y, H:i') ?? '-';
    $updatedAt = $record->updated_at?->diffForHumans() ?? '-';
    $takenAt = $screening?->taken_at?->translatedFormat('d M Y, H:i') ?? 'Belum terhubung';
    $studentInitial = $student?->avatar_initial ?: collect(preg_split('/\s+/', trim($student?->name ?? 'Siswa')) ?: [])
        ->filter()
        ->take(2)
        ->map(fn (string $part): string => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
@endphp

<style>
    .mentari-risk-view {
        --risk-danger: 225 29 72;
        --risk-warning: 245 158 11;
        --risk-success: 16 185 129;
        --risk-sky: 14 165 233;
        display: grid;
        gap: .9rem;
    }

    .mentari-risk-view *,
    .mentari-risk-view *::before,
    .mentari-risk-view *::after {
        box-sizing: border-box;
    }

    .mentari-risk-hero,
    .mentari-risk-card,
    .mentari-risk-stat {
        border: 1px solid rgb(226 232 240 / .92);
        border-radius: .5rem;
        background: rgb(255 255 255 / .97);
        box-shadow: 0 10px 26px rgb(15 23 42 / .055);
    }

    .dark .mentari-risk-hero,
    .dark .mentari-risk-card,
    .dark .mentari-risk-stat {
        border-color: rgb(148 163 184 / .16);
        background: rgb(15 23 42 / .9);
        box-shadow: 0 14px 32px rgb(2 6 23 / .22);
    }

    .mentari-risk-hero {
        overflow: hidden;
        border-top: 4px solid rgb(var(--risk-{{ $levelMeta['tone'] === 'danger' ? 'danger' : ($levelMeta['tone'] === 'warning' ? 'warning' : 'success') }}));
        background:
            linear-gradient(135deg, rgb(var(--risk-{{ $levelMeta['tone'] === 'danger' ? 'danger' : ($levelMeta['tone'] === 'warning' ? 'warning' : 'success') }}) / .12), rgb(255 255 255 / .98) 42%),
            linear-gradient(90deg, rgb(var(--risk-sky) / .08), transparent 58%);
    }

    .dark .mentari-risk-hero {
        background:
            linear-gradient(135deg, rgb(var(--risk-{{ $levelMeta['tone'] === 'danger' ? 'danger' : ($levelMeta['tone'] === 'warning' ? 'warning' : 'success') }}) / .18), rgb(15 23 42 / .94) 48%),
            linear-gradient(90deg, rgb(var(--risk-sky) / .12), transparent 62%);
    }

    .mentari-risk-hero__inner {
        display: flex;
        gap: 1rem;
        align-items: flex-start;
        justify-content: space-between;
        padding: 1rem;
    }

    .mentari-risk-title {
        display: flex;
        min-width: 0;
        gap: .82rem;
        align-items: flex-start;
    }

    .mentari-risk-title__icon {
        display: grid;
        width: 3rem;
        height: 3rem;
        flex: 0 0 auto;
        place-items: center;
        border-radius: .5rem;
        color: white;
    }

    .mentari-risk-title__icon--danger {
        background: rgb(var(--risk-danger));
        box-shadow: 0 12px 20px rgb(var(--risk-danger) / .22);
    }

    .mentari-risk-title__icon--warning {
        background: rgb(var(--risk-warning));
        box-shadow: 0 12px 20px rgb(var(--risk-warning) / .22);
    }

    .mentari-risk-title__icon--success {
        background: rgb(var(--risk-success));
        box-shadow: 0 12px 20px rgb(var(--risk-success) / .22);
    }

    .mentari-risk-title__icon .fi-icon {
        width: 1.4rem;
        height: 1.4rem;
    }

    .mentari-risk-eyebrow {
        color: rgb(71 85 105);
        font-size: .72rem;
        font-weight: 850;
        text-transform: uppercase;
    }

    .dark .mentari-risk-eyebrow {
        color: rgb(148 163 184);
    }

    .mentari-risk-heading {
        margin: .16rem 0 0;
        color: rgb(15 23 42);
        font-size: 1.2rem;
        font-weight: 900;
        line-height: 1.2;
    }

    .dark .mentari-risk-heading,
    .dark .mentari-risk-card__title,
    .dark .mentari-risk-student__name,
    .dark .mentari-risk-metric__score,
    .dark .mentari-risk-timeline__value {
        color: rgb(248 250 252);
    }

    .mentari-risk-copy {
        max-width: 52rem;
        margin: .38rem 0 0;
        color: rgb(71 85 105);
        font-size: .82rem;
        line-height: 1.5;
    }

    .dark .mentari-risk-copy,
    .dark .mentari-risk-card__copy,
    .dark .mentari-risk-student__meta,
    .dark .mentari-risk-timeline__label {
        color: rgb(203 213 225);
    }

    .mentari-risk-badges {
        display: flex;
        flex-wrap: wrap;
        gap: .45rem;
        justify-content: flex-end;
    }

    .mentari-risk-badge {
        display: inline-flex;
        align-items: center;
        gap: .35rem;
        border-radius: .5rem;
        padding: .42rem .58rem;
        font-size: .72rem;
        font-weight: 850;
        white-space: nowrap;
    }

    .mentari-risk-badge .fi-icon {
        width: .92rem;
        height: .92rem;
    }

    .mentari-risk-badge--danger {
        border: 1px solid rgb(254 205 211);
        background: rgb(255 241 242);
        color: rgb(190 18 60);
    }

    .mentari-risk-badge--warning {
        border: 1px solid rgb(253 230 138);
        background: rgb(255 251 235);
        color: rgb(146 64 14);
    }

    .mentari-risk-badge--success {
        border: 1px solid rgb(167 243 208);
        background: rgb(236 253 245);
        color: rgb(5 95 70);
    }

    .mentari-risk-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: .65rem;
    }

    .mentari-risk-stat {
        display: grid;
        gap: .22rem;
        min-height: 5.2rem;
        padding: .78rem;
    }

    .mentari-risk-stat__label {
        color: rgb(100 116 139);
        font-size: .68rem;
        font-weight: 850;
        text-transform: uppercase;
    }

    .mentari-risk-stat__value {
        overflow: hidden;
        color: rgb(15 23 42);
        font-size: .98rem;
        font-weight: 900;
        line-height: 1.2;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .dark .mentari-risk-stat__value {
        color: rgb(248 250 252);
    }

    .mentari-risk-stat__note {
        color: rgb(100 116 139);
        font-size: .72rem;
        line-height: 1.35;
    }

    .mentari-risk-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.35fr) minmax(18rem, .65fr);
        gap: .85rem;
        align-items: start;
    }

    .mentari-risk-main,
    .mentari-risk-side {
        display: grid;
        gap: .85rem;
    }

    .mentari-risk-card {
        padding: .9rem;
    }

    .mentari-risk-card--message {
        border-top: 3px solid rgb(var(--risk-danger));
    }

    .mentari-risk-card--recommendation {
        border-top: 3px solid rgb(var(--risk-success));
    }

    .mentari-risk-card--screening {
        border-top: 3px solid rgb(var(--risk-sky));
    }

    .mentari-risk-card__head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .75rem;
        margin-bottom: .62rem;
    }

    .mentari-risk-card__title {
        display: flex;
        align-items: center;
        gap: .42rem;
        color: rgb(15 23 42);
        font-size: .92rem;
        font-weight: 900;
        line-height: 1.2;
    }

    .mentari-risk-card__title .fi-icon {
        width: 1rem;
        height: 1rem;
    }

    .mentari-risk-card__copy {
        color: rgb(51 65 85);
        font-size: .86rem;
        line-height: 1.65;
    }

    .mentari-risk-card__copy p {
        margin: 0;
    }

    .mentari-risk-card__copy p + p {
        margin-top: .65rem;
    }

    .mentari-risk-screening {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: .58rem;
    }

    .mentari-risk-metric {
        border: 1px solid rgb(226 232 240 / .9);
        border-radius: .5rem;
        padding: .68rem;
        background: rgb(248 250 252 / .72);
    }

    .dark .mentari-risk-metric {
        border-color: rgb(148 163 184 / .16);
        background: rgb(15 23 42 / .54);
    }

    .mentari-risk-metric__label {
        color: rgb(100 116 139);
        font-size: .68rem;
        font-weight: 850;
        text-transform: uppercase;
    }

    .mentari-risk-metric__score {
        margin-top: .28rem;
        color: rgb(15 23 42);
        font-size: 1.22rem;
        font-weight: 900;
        line-height: 1;
    }

    .mentari-risk-metric__severity {
        margin-top: .28rem;
        color: rgb(71 85 105);
        font-size: .74rem;
        font-weight: 800;
    }

    .dark .mentari-risk-metric__severity {
        color: rgb(203 213 225);
    }

    .mentari-risk-student {
        display: flex;
        min-width: 0;
        align-items: flex-start;
        gap: .75rem;
    }

    .mentari-risk-student__avatar {
        display: grid;
        width: 2.8rem;
        height: 2.8rem;
        flex: 0 0 auto;
        place-items: center;
        border-radius: .55rem;
        background: linear-gradient(135deg, rgb(var(--risk-sky)), rgb(var(--risk-success)));
        color: white;
        font-size: .82rem;
        font-weight: 900;
        box-shadow: 0 12px 22px rgb(var(--risk-sky) / .18);
    }

    .mentari-risk-student__name {
        overflow: hidden;
        color: rgb(15 23 42);
        font-size: .95rem;
        font-weight: 900;
        line-height: 1.25;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .mentari-risk-student__meta {
        margin-top: .24rem;
        color: rgb(71 85 105);
        font-size: .76rem;
        line-height: 1.45;
    }

    .mentari-risk-info-list,
    .mentari-risk-timeline {
        display: grid;
        gap: .58rem;
        margin-top: .75rem;
    }

    .mentari-risk-info-list__item,
    .mentari-risk-timeline__item {
        display: grid;
        grid-template-columns: 1.65rem minmax(0, 1fr);
        gap: .55rem;
        align-items: start;
    }

    .mentari-risk-info-list__icon,
    .mentari-risk-timeline__icon {
        display: grid;
        width: 1.65rem;
        height: 1.65rem;
        place-items: center;
        border-radius: .45rem;
        background: rgb(241 245 249);
        color: rgb(71 85 105);
    }

    .dark .mentari-risk-info-list__icon,
    .dark .mentari-risk-timeline__icon {
        background: rgb(30 41 59);
        color: rgb(203 213 225);
    }

    .mentari-risk-info-list__icon .fi-icon,
    .mentari-risk-timeline__icon .fi-icon {
        width: .88rem;
        height: .88rem;
    }

    .mentari-risk-timeline__label {
        color: rgb(100 116 139);
        font-size: .68rem;
        font-weight: 850;
        text-transform: uppercase;
    }

    .mentari-risk-timeline__value {
        margin-top: .08rem;
        color: rgb(15 23 42);
        font-size: .8rem;
        font-weight: 720;
        line-height: 1.35;
    }

    .mentari-risk-empty {
        border: 1px dashed rgb(203 213 225);
        border-radius: .5rem;
        padding: .8rem;
        color: rgb(100 116 139);
        font-size: .8rem;
        background: rgb(248 250 252 / .72);
    }

    .dark .mentari-risk-empty {
        border-color: rgb(71 85 105);
        color: rgb(148 163 184);
        background: rgb(15 23 42 / .54);
    }

    @media (max-width: 1080px) {
        .mentari-risk-stats,
        .mentari-risk-layout {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .mentari-risk-main {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 720px) {
        .mentari-risk-hero__inner,
        .mentari-risk-stats,
        .mentari-risk-layout,
        .mentari-risk-screening {
            grid-template-columns: 1fr;
        }

        .mentari-risk-hero__inner {
            display: grid;
        }

        .mentari-risk-badges {
            justify-content: flex-start;
        }
    }
</style>

<div class="mentari-risk-view">
    <section class="mentari-risk-hero">
        <div class="mentari-risk-hero__inner">
            <div class="mentari-risk-title">
                <div class="mentari-risk-title__icon mentari-risk-title__icon--{{ $levelMeta['tone'] }}">
                    <x-filament::icon :icon="$levelMeta['icon']" />
                </div>

                <div>
                    <div class="mentari-risk-eyebrow">Detail alert risiko #{{ $record->id }}</div>
                    <h3 class="mentari-risk-heading">{{ $record->title }}</h3>
                    <p class="mentari-risk-copy">{{ $levelMeta['summary'] }}</p>
                </div>
            </div>

            <div class="mentari-risk-badges">
                <div class="mentari-risk-badge mentari-risk-badge--{{ $levelMeta['tone'] }}">
                    <x-filament::icon :icon="$levelMeta['icon']" />
                    <span>{{ $levelMeta['label'] }}</span>
                </div>

                <div class="mentari-risk-badge mentari-risk-badge--{{ $statusMeta['tone'] }}">
                    <x-filament::icon :icon="$statusMeta['icon']" />
                    <span>{{ $statusMeta['label'] }}</span>
                </div>
            </div>
        </div>
    </section>

    <section class="mentari-risk-stats" aria-label="Ringkasan alert">
        <article class="mentari-risk-stat">
            <div class="mentari-risk-stat__label">Siswa</div>
            <div class="mentari-risk-stat__value">{{ $student?->name ?? 'Siswa tidak ditemukan' }}</div>
            <div class="mentari-risk-stat__note">{{ $classroom }}</div>
        </article>

        <article class="mentari-risk-stat">
            <div class="mentari-risk-stat__label">Sekolah</div>
            <div class="mentari-risk-stat__value">{{ $school }}</div>
            <div class="mentari-risk-stat__note">{{ $student?->email ?? 'Email belum diisi' }}</div>
        </article>

        <article class="mentari-risk-stat">
            <div class="mentari-risk-stat__label">Skor DASS-21</div>
            <div class="mentari-risk-stat__value">{{ $screeningTotal === null ? 'Belum ada' : $screeningTotal.' poin' }}</div>
            <div class="mentari-risk-stat__note">Screening: {{ $takenAt }}</div>
        </article>

        <article class="mentari-risk-stat">
            <div class="mentari-risk-stat__label">Status</div>
            <div class="mentari-risk-stat__value">{{ $statusMeta['label'] }}</div>
            <div class="mentari-risk-stat__note">{{ $statusMeta['description'] }}</div>
        </article>
    </section>

    <section class="mentari-risk-layout">
        <div class="mentari-risk-main">
            <article class="mentari-risk-card mentari-risk-card--message">
                <div class="mentari-risk-card__head">
                    <div class="mentari-risk-card__title">
                        <x-filament::icon icon="heroicon-o-chat-bubble-left-right" />
                        <span>Pesan alert</span>
                    </div>
                </div>

                <div class="mentari-risk-card__copy">
                    {!! collect(preg_split("/\r\n|\n|\r/", trim((string) $record->message)) ?: [])
                        ->filter()
                        ->map(fn (string $paragraph): string => '<p>'.e($paragraph).'</p>')
                        ->implode('') ?: '<p>Pesan alert belum diisi.</p>' !!}
                </div>
            </article>

            <article class="mentari-risk-card mentari-risk-card--recommendation">
                <div class="mentari-risk-card__head">
                    <div class="mentari-risk-card__title">
                        <x-filament::icon icon="heroicon-o-clipboard-document-check" />
                        <span>Rekomendasi tindak lanjut</span>
                    </div>
                </div>

                <div class="mentari-risk-card__copy">
                    {!! collect(preg_split("/\r\n|\n|\r/", trim((string) $record->recommendation)) ?: [])
                        ->filter()
                        ->map(fn (string $paragraph): string => '<p>'.e($paragraph).'</p>')
                        ->implode('') ?: '<p>Rekomendasi belum diisi.</p>' !!}
                </div>
            </article>

            <article class="mentari-risk-card mentari-risk-card--screening">
                <div class="mentari-risk-card__head">
                    <div class="mentari-risk-card__title">
                        <x-filament::icon icon="heroicon-o-chart-bar-square" />
                        <span>Konteks screening</span>
                    </div>
                    <div class="mentari-risk-badge mentari-risk-badge--success">
                        <x-filament::icon icon="heroicon-o-calendar-days" />
                        <span>{{ $takenAt }}</span>
                    </div>
                </div>

                @if ($screening)
                    <div class="mentari-risk-screening">
                        @foreach ($screeningMetrics as $metric)
                            <div class="mentari-risk-metric">
                                <div class="mentari-risk-metric__label">{{ $metric['label'] }}</div>
                                <div class="mentari-risk-metric__score">{{ $metric['score'] }}</div>
                                <div class="mentari-risk-metric__severity">{{ $metric['severity'] }}</div>
                            </div>
                        @endforeach
                    </div>

                    @if (filled($screening->summary))
                        <div class="mentari-risk-card__copy" style="margin-top: .75rem;">
                            {!! collect(preg_split("/\r\n|\n|\r/", trim((string) $screening->summary)) ?: [])
                                ->filter()
                                ->map(fn (string $paragraph): string => '<p>'.e($paragraph).'</p>')
                                ->implode('') !!}
                        </div>
                    @endif
                @else
                    <div class="mentari-risk-empty">
                        Alert ini belum terhubung ke hasil screening tertentu. Gunakan pesan dan rekomendasi alert sebagai acuan tindak lanjut.
                    </div>
                @endif
            </article>
        </div>

        <aside class="mentari-risk-side">
            <article class="mentari-risk-card">
                <div class="mentari-risk-card__head">
                    <div class="mentari-risk-card__title">
                        <x-filament::icon icon="heroicon-o-user-circle" />
                        <span>Profil siswa</span>
                    </div>
                </div>

                <div class="mentari-risk-student">
                    <div class="mentari-risk-student__avatar">{{ $studentInitial ?: 'S' }}</div>
                    <div style="min-width: 0;">
                        <div class="mentari-risk-student__name">{{ $student?->name ?? 'Siswa tidak ditemukan' }}</div>
                        <div class="mentari-risk-student__meta">
                            {{ $student?->email ?? 'Email belum diisi' }}<br>
                            {{ $classroom }}<br>
                            {{ $school }}
                        </div>
                    </div>
                </div>

                <div class="mentari-risk-info-list">
                    <div class="mentari-risk-info-list__item">
                        <div class="mentari-risk-info-list__icon">
                            <x-filament::icon icon="heroicon-o-fire" />
                        </div>
                        <div>
                            <div class="mentari-risk-timeline__label">Streak login</div>
                            <div class="mentari-risk-timeline__value">{{ (int) ($student?->streak_days ?? 0) }} hari</div>
                        </div>
                    </div>

                    <div class="mentari-risk-info-list__item">
                        <div class="mentari-risk-info-list__icon">
                            <x-filament::icon icon="heroicon-o-clock" />
                        </div>
                        <div>
                            <div class="mentari-risk-timeline__label">Aktivitas terakhir</div>
                            <div class="mentari-risk-timeline__value">{{ $student?->last_activity_date?->translatedFormat('d M Y') ?? 'Belum ada aktivitas' }}</div>
                        </div>
                    </div>
                </div>
            </article>

            <article class="mentari-risk-card">
                <div class="mentari-risk-card__head">
                    <div class="mentari-risk-card__title">
                        <x-filament::icon icon="heroicon-o-clock" />
                        <span>Riwayat alert</span>
                    </div>
                </div>

                <div class="mentari-risk-timeline">
                    <div class="mentari-risk-timeline__item">
                        <div class="mentari-risk-timeline__icon">
                            <x-filament::icon icon="heroicon-o-plus-circle" />
                        </div>
                        <div>
                            <div class="mentari-risk-timeline__label">Dibuat</div>
                            <div class="mentari-risk-timeline__value">{{ $createdAt }}</div>
                        </div>
                    </div>

                    <div class="mentari-risk-timeline__item">
                        <div class="mentari-risk-timeline__icon">
                            <x-filament::icon icon="heroicon-o-arrow-path" />
                        </div>
                        <div>
                            <div class="mentari-risk-timeline__label">Diperbarui</div>
                            <div class="mentari-risk-timeline__value">{{ $updatedAt }}</div>
                        </div>
                    </div>

                    <div class="mentari-risk-timeline__item">
                        <div class="mentari-risk-timeline__icon">
                            <x-filament::icon :icon="$record->dismissed_at ? 'heroicon-o-check-circle' : 'heroicon-o-envelope'" />
                        </div>
                        <div>
                            <div class="mentari-risk-timeline__label">Status baca</div>
                            <div class="mentari-risk-timeline__value">{{ $statusMeta['description'] }}</div>
                        </div>
                    </div>
                </div>
            </article>
        </aside>
    </section>
</div>
