@php
    $pct = fn (?float $v) => $v === null ? '–' : number_format($v, 1, ',', ' ').' %';
    $nb = fn (int $n, string $mot) => number_format($n, 0, ',', ' ').' '.$mot.($n > 1 ? 's' : '');
    $maxRate = max(1, (float) $performance['categories']->max('rate'));
@endphp
<x-app-layout title="Tableau de bord — Agrikoom">
<style>@verbatim
#agk-admin{--b:#7D5A50;--bf:#5A3F38;--bc:#F6F0EC;--l:#E9DFD8;--e:#2B211D;--g:#6F625B;--v:#1F7A4D;background:#FBF9F7;color:var(--e);padding:28px 0 56px;font-size:14px;line-height:1.5}
#agk-admin *{box-sizing:border-box}
#agk-admin .w{max-width:1200px;margin:0 auto;padding:0 20px;display:grid;gap:20px}
#agk-admin .w>*,#agk-admin .g>*{min-width:0}
#agk-admin h1{font-size:26px;font-weight:800;line-height:1.2;margin:0}
#agk-admin h2{font-size:16px;font-weight:700;line-height:1.3;margin:0}
#agk-admin p{margin:0}
#agk-admin .s{color:var(--g);font-size:13px}
#agk-admin .top{display:flex;flex-wrap:wrap;gap:16px;align-items:center;justify-content:space-between}
#agk-admin .per{display:flex;flex-wrap:wrap;gap:4px;background:#fff;border:1px solid var(--l);border-radius:12px;padding:4px}
#agk-admin button{font:inherit;cursor:pointer;border:0;background:none;color:var(--g);border-radius:9px;padding:8px 13px;min-height:40px;font-weight:600}
#agk-admin button:hover{background:var(--bc);color:var(--bf)}
#agk-admin button.on{background:var(--b);color:#fff}
#agk-admin :is(a,button):focus-visible{outline:2px solid var(--b);outline-offset:2px}
#agk-admin .c{background:#fff;border:1px solid var(--l);border-radius:16px;padding:20px}
#agk-admin .g{display:grid;gap:20px}
#agk-admin .k{grid-template-columns:1.5fr 1fr 1fr 1fr}
#agk-admin .g21{grid-template-columns:2fr 1fr}
#agk-admin .g2{grid-template-columns:1fr 1fr}
#agk-admin .n{font-size:34px;font-weight:800;line-height:1.1;margin:8px 0 6px;font-variant-numeric:tabular-nums}
#agk-admin .main{background:var(--bf);border-color:var(--bf);color:#fff}
#agk-admin .main .n{font-size:46px}
#agk-admin .main .s{color:#E8DAD3}
#agk-admin .main b{color:#fff}
#agk-admin .t{font-weight:600}
#agk-admin .up{color:var(--v);font-weight:600}
#agk-admin .dn{color:#A23B2A;font-weight:600}
#agk-admin .hd{display:flex;flex-wrap:wrap;gap:8px 16px;justify-content:space-between;align-items:center;margin-bottom:14px}
#agk-admin .ch{position:relative;height:240px}
#agk-admin .bar{height:8px;border-radius:4px;background:var(--bc);overflow:hidden}
#agk-admin .bar i{display:block;height:100%;border-radius:4px;background:var(--b)}
#agk-admin .r{display:flex;justify-content:space-between;gap:12px;align-items:baseline}
#agk-admin .li{display:grid;margin:0;padding:0;list-style:none}
#agk-admin .li{grid-template-columns:minmax(0,1fr)}
#agk-admin .li>li{padding:11px 0;border-top:1px solid var(--l)}
#agk-admin .li>li:first-of-type{border-top:0;padding-top:0}
#agk-admin .li>li:last-child{padding-bottom:0}
#agk-admin .el{overflow:hidden;text-overflow:ellipsis;white-space:nowrap;min-width:0}
#agk-admin .li a{color:inherit;text-decoration:none;font-weight:600}
#agk-admin .li a:hover{color:var(--b);text-decoration:underline}
#agk-admin .sc{overflow-x:auto}
#agk-admin table{width:100%;border-collapse:collapse;font-variant-numeric:tabular-nums}
#agk-admin th{font-size:13px;font-weight:600;color:var(--g);text-align:right;padding:0 0 8px 14px}
#agk-admin td{text-align:right;padding:9px 0 9px 14px;border-top:1px solid var(--l);white-space:nowrap}
#agk-admin :is(th,td):first-child{text-align:left;padding-left:0}
#agk-admin td.ti{max-width:0;width:60%;overflow:hidden;text-overflow:ellipsis}
#agk-admin td a{color:inherit;font-weight:600;text-decoration:none}
#agk-admin td a:hover{color:var(--b);text-decoration:underline}
#agk-admin .m{display:grid;grid-template-columns:repeat(5,1fr);gap:12px}
#agk-admin .m .c{padding:16px}
#agk-admin .m a{display:inline-flex;align-items:center;min-height:40px;color:var(--b);font-weight:700;text-decoration:none;margin-right:14px}
#agk-admin .m a:hover{text-decoration:underline}
#agk-admin .er{background:#FBEDEA;color:#8A2F20;border-radius:12px;padding:12px 16px}
#agk-admin [aria-busy=true]{opacity:.55}
@media(max-width:1000px){#agk-admin .k{grid-template-columns:1fr 1fr}#agk-admin .main{grid-column:1/-1}#agk-admin .g21,#agk-admin .g2{grid-template-columns:1fr}#agk-admin .m{grid-template-columns:1fr 1fr}}
@media(max-width:560px){#agk-admin .w{padding:0 14px;gap:14px}#agk-admin .g{gap:14px}#agk-admin .c{padding:16px}#agk-admin .k .c:last-child{grid-column:1/-1}#agk-admin .per{width:100%}#agk-admin .per button{flex:1 1 30%;padding:8px 6px}#agk-admin .n{font-size:28px}#agk-admin td.ti{width:50%}#agk-admin .fi :is(th,td):is(:nth-child(2),:last-child){display:none}#agk-admin :is(th,td){padding-left:10px}}
@endverbatim</style>

<div id="agk-admin" x-data="tableauAgrikoom({{ Js::from($stats) }}, '{{ route('admin.dashboard.stats') }}')">
<div class="w">
    <div class="top">
        <div>
            <h1>Tableau de bord</h1>
            <p class="s">Mis à jour à <span x-text="s.updated_at">{{ $stats['updated_at'] }}</span></p>
        </div>
        <div class="per" role="group" aria-label="Période">
            @foreach (['today' => 'Aujourd\'hui', 'week' => '7 jours', 'month' => '30 jours', 'year' => 'Cette année', 'all' => 'Tout'] as $key => $label)
                <button type="button" @click="load('{{ $key }}')" :class="{ on: s.period === '{{ $key }}' }" :aria-pressed="s.period === '{{ $key }}'">{{ $label }}</button>
            @endforeach
            <button type="button" @click="load(s.period)" :disabled="busy">Actualiser</button>
        </div>
    </div>

    <p class="er" role="alert" x-show="error" x-cloak style="display:none">Les chiffres n'ont pas pu être actualisés. Vérifiez la connexion, puis touchez « Actualiser ».</p>

    <div class="g k" :aria-busy="busy">
        <div class="c main">
            <p class="t">Taux de clics des annonces</p>
            <p class="n" x-text="pct(s.rate.percent)">{{ $pct($stats['rate']['percent']) }}</p>
            <p class="s"><b x-text="nb(s.rate.clicks, 'clic')"></b> pour <b x-text="nb(s.rate.views, 'vue')"></b><span x-text="s.rate.scope === 'period' ? ' sur la période choisie.' : ', mesuré depuis le ' + s.rate.since + '.'"></span></p>
            <p class="s" x-show="s.rate.scope === 'since' && s.period !== 'all'">Ce taux ne change pas encore avec la période : les vues commencent tout juste à être datées.</p>
        </div>
        <div class="c">
            <p class="t">Clics vers les vendeurs</p>
            <p class="n" x-text="num(s.contacts.total)">{{ $stats['contacts']['total'] }}</p>
            <p class="s" x-html="delta(s.contacts.total, s.contacts.previous)"></p>
            <p class="s">Environ <span x-text="nb(s.contacts.visitors, 'visiteur')"></span></p>
        </div>
        <div class="c">
            <p class="t">Annonces contactées</p>
            <p class="n"><span x-text="num(s.reach.contacted)">{{ $stats['reach']['contacted'] }}</span></p>
            <p class="s">sur <span x-text="num(s.reach.active)"></span> en ligne, soit <span x-text="pct(s.reach.percent)"></span></p>
        </div>
        <div class="c">
            <p class="t">Inscriptions</p>
            <p class="n" x-text="num(s.users.period)">{{ $stats['users']['period'] }}</p>
            <p class="s" x-html="delta(s.users.period, s.users.previous)"></p>
            <p class="s"><span x-text="num(s.users.verified)"></span> avec téléphone vérifié, <span x-text="num(s.users.total)"></span> membres en tout</p>
        </div>
    </div>

    <div class="g g21" :aria-busy="busy">
        <div class="c">
            <div class="hd">
                <h2 x-text="serie === 'contacts' ? 'Clics vers les vendeurs' : 'Inscriptions'">Clics vers les vendeurs</h2>
                <div class="per" role="group" aria-label="Donnée affichée">
                    <button type="button" @click="show('contacts')" :class="{ on: serie === 'contacts' }" :aria-pressed="serie === 'contacts'">Clics</button>
                    <button type="button" @click="show('users')" :class="{ on: serie === 'users' }" :aria-pressed="serie === 'users'">Inscriptions</button>
                </div>
            </div>
            <div class="ch"><canvas x-ref="graph" role="img" aria-label="Évolution sur la période choisie"></canvas></div>
        </div>
        <div class="c">
            <div class="hd"><h2>Moyens de contact</h2></div>
            <ul class="li">
                <template x-for="c in s.channels" :key="c.key">
                    <li>
                        <div class="r"><span class="t" x-text="c.label"></span><span><b x-text="num(c.count)"></b> <span class="s" x-text="c.percent === null ? '' : '(' + pct(c.percent) + ')'"></span></span></div>
                        <div class="bar" style="margin-top:7px"><i :style="'width:' + (c.percent || 0) + '%'"></i></div>
                    </li>
                </template>
            </ul>
            <p class="s" style="margin-top:14px">Un clic sur « Appeler » ouvre le téléphone. Il ne prouve pas que l'appel a eu lieu.</p>
        </div>
    </div>

    <div class="g g2">
        <div class="c">
            <div class="hd"><div><h2>Annonces qui attirent des contacts</h2><p class="s">Depuis le {{ $countedSince }}</p></div></div>
            @if ($performance['top']->isEmpty())
                <p class="s">Aucun clic enregistré pour le moment.</p>
            @else
                <div class="sc"><table>
                    <thead><tr><th scope="col">Annonce</th><th scope="col">Vues</th><th scope="col">Clics</th><th scope="col">Taux</th></tr></thead>
                    <tbody>
                    @foreach ($performance['top'] as $l)
                        <tr><td class="ti"><a href="{{ route('listings.show', $l) }}" title="{{ $l->title }}">{{ $l->title }}</a></td><td>{{ $l->views_count }}</td><td>{{ $l->clicks }}</td><td>{{ $pct($l->rate) }}</td></tr>
                    @endforeach
                    </tbody>
                </table></div>
            @endif
        </div>
        <div class="c">
            <div class="hd"><div><h2>Vues, mais jamais contactées</h2><p class="s">Photo, prix ou description à revoir en priorité</p></div></div>
            @if ($performance['silent']->isEmpty())
                <p class="s">Aucune annonce de 5 vues ou plus sans contact.</p>
            @else
                <div class="sc"><table>
                    <thead><tr><th scope="col">Annonce</th><th scope="col">Vues</th><th scope="col"><span class="sr-only">Action</span></th></tr></thead>
                    <tbody>
                    @foreach ($performance['silent'] as $l)
                        <tr><td class="ti"><a href="{{ route('listings.show', $l) }}" title="{{ $l->title }}">{{ $l->title }}</a></td><td>{{ $l->views_count }}</td><td><a href="{{ route('listings.edit', $l) }}" style="color:var(--b)">Modifier</a></td></tr>
                    @endforeach
                    </tbody>
                </table></div>
            @endif
        </div>
    </div>

    <div class="c">
        <div class="hd"><div><h2>Taux de clics par filière</h2><p class="s">Annonces en ligne, depuis le {{ $countedSince }}</p></div></div>
        <div class="sc fi"><table>
            <thead><tr><th scope="col">Filière</th><th scope="col">Annonces</th><th scope="col">Vues</th><th scope="col">Clics</th><th scope="col">Taux</th><th scope="col" style="width:26%"><span class="sr-only">Comparaison</span></th></tr></thead>
            <tbody>
            @foreach ($performance['categories'] as $c)
                <tr><td class="t">{{ $c->name }}</td><td>{{ $c->listings }}</td><td>{{ $c->views }}</td><td>{{ $c->clicks }}</td><td>{{ $pct($c->rate) }}</td><td><div class="bar"><i style="width:{{ round(($c->rate ?? 0) / $maxRate * 100) }}%"></i></div></td></tr>
            @endforeach
            </tbody>
        </table></div>
    </div>

    <div class="g g2">
        <div class="c">
            <div class="hd"><h2>Activité récente</h2></div>
            <ul class="li">
                @forelse ($activities as $a)
                    <li><div class="r"><span class="t">{{ $a['title'] }}</span><span class="s" style="white-space:nowrap">{{ $a['at']->diffForHumans() }}</span></div><p class="s el">{{ $a['detail'] }} ({{ $a['meta'] }})</p></li>
                @empty
                    <li class="s">Aucune activité pour le moment.</li>
                @endforelse
            </ul>
        </div>
        <div class="c">
            <div class="hd"><div><h2>Vendeurs à vérifier</h2><p class="s">Téléphone non confirmé, avec des annonces publiées</p></div></div>
            <ul class="li">
                @forelse ($sellersToVerify as $v)
                    <li><div class="r"><a class="el" href="{{ route('listings.mine', ['user_id' => $v->id, 'filter' => 'all']) }}">{{ $v->name }}</a><span class="s" style="white-space:nowrap">{{ $nb($v->listings_count, 'annonce') }}, {{ $nb($v->received_contact_events_count, 'clic') }}</span></div><p class="s">{{ $v->phone ?: 'Pas de numéro' }}</p></li>
                @empty
                    <li class="s">Tous les vendeurs sont vérifiés.</li>
                @endforelse
            </ul>
        </div>
    </div>

    <div class="m">
        @foreach ($sections as [$titre, $etat, $lien, $action, $lienAction])
            <div class="c"><h2>{{ $titre }}</h2><p class="s">{{ $etat }}</p><a href="{{ $lien }}">Gérer</a><a href="{{ $lienAction }}">{{ $action }}</a></div>
        @endforeach
    </div>
</div>
</div>

<script>
function tableauAgrikoom(initial, url) {
    let graph = null, demande = 0;
    return {
        s: initial, serie: 'contacts', busy: false, error: false,
        init() { this.$nextTick(() => this.draw()); },
        num: v => new Intl.NumberFormat('fr-FR').format(v || 0),
        pct: v => v === null ? '–' : new Intl.NumberFormat('fr-FR', { minimumFractionDigits: 1, maximumFractionDigits: 1 }).format(v) + ' %',
        nb(n, mot) { return this.num(n) + ' ' + mot + (n > 1 ? 's' : ''); },
        delta(n, avant) {
            if (avant === null) return '';
            const d = n - avant;
            if (d === 0) return 'Autant que la période précédente';
            return `<span class="${d > 0 ? 'up' : 'dn'}">${d > 0 ? '+' : '−'}${this.num(Math.abs(d))}</span> par rapport à la période précédente`;
        },
        async load(periode) {
            const id = ++demande;
            this.busy = true; this.error = false;
            try {
                const r = await fetch(url + '?period=' + periode, { headers: { Accept: 'application/json' } });
                if (!r.ok) throw new Error(r.status);
                const data = await r.json();
                if (id === demande) { this.s = data; this.draw(); }
            } catch (e) {
                if (id === demande) this.error = true;
            } finally {
                if (id === demande) this.busy = false;
            }
        },
        show(serie) { this.serie = serie; this.draw(); },
        draw() {
            if (!window.Chart) return;
            graph?.destroy();
            graph = new window.Chart(this.$refs.graph, {
                type: 'bar',
                data: { labels: this.s.timeline.map(t => t.label), datasets: [{ data: this.s.timeline.map(t => t[this.serie]), backgroundColor: '#7D5A50', borderRadius: 4, maxBarThickness: 42 }] },
                options: {
                    responsive: true, maintainAspectRatio: false, animation: false,
                    plugins: { legend: { display: false }, tooltip: { displayColors: false, callbacks: { label: i => this.nb(i.raw, this.serie === 'contacts' ? 'clic' : 'inscription') } } },
                    scales: {
                        x: { grid: { display: false }, border: { display: false }, ticks: { color: '#6F625B', maxRotation: 0, autoSkipPadding: 14 } },
                        y: { beginAtZero: true, suggestedMax: 4, border: { display: false }, grid: { color: '#F0E8E2' }, ticks: { color: '#6F625B', precision: 0 } }
                    }
                }
            });
        }
    };
}
</script>
</x-app-layout>
