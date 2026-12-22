<?php

namespace App\Providers;

use App\Enums\StaffPermission;
use App\Models\AccountFreeze;
use App\Models\AccountRequirement;
use App\Models\Canary\Account;
use App\Models\Canary\BoostedBoss;
use App\Models\Canary\BoostedCreature;
use App\Models\Canary\PlayerOnline;
use App\Models\ScheduledEvent;
use App\Models\SiteNotice;
use App\Policies\GuildPolicy;
use App\Support\AdminMenu;
use App\Support\World;
use App\Support\Worlds;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    /**
     * @return array{boostname: string, image: string|null}|null
     */
    private function boosted(?object $row): ?array
    {
        return $row ? ['boostname' => $row->boostname, 'image' => $this->creatureImage($row)] : null;
    }

    /**
     * Imagem da criatura em public/images/creatures: "ex-<item>.png" para looktypeEx, senão "<looktype>.png".
     */
    private function creatureImage(object $row): ?string
    {
        $file = ((int) ($row->looktypeEx ?? 0)) > 0
            ? 'ex-'.(int) $row->looktypeEx.'.png'
            : (int) ($row->looktype ?? 0).'.png';

        return is_file(public_path('images/creatures/'.$file)) ? '/images/creatures/'.$file : null;
    }

    public function boot(): void
    {
        foreach (GuildPolicy::ABILITIES as $ability => $method) {
            Gate::define($ability, [GuildPolicy::class, $method]);
        }

        // Painel da equipe: entra quem tem cargo no site; cada permissão vira um Gate (ex.: @can('players.ban', $world)).
        Gate::define('admin.access', fn (Account $account) => $account->staffMember !== null);
        foreach (StaffPermission::cases() as $permission) {
            Gate::define($permission->value, fn (Account $account, ?World $world = null) => (bool) $account->staffMember?->allows($permission, $world));
        }

        // Layout do painel da equipe: menu lateral filtrado pelas permissões e o cargo de quem está logado.
        View::composer('layouts.admin', function ($view) {
            $account = auth()->user();
            $view->with('adminMenu', $account ? AdminMenu::for($account) : [])
                ->with('staffMember', $account?->staffMember?->setRelation('account', $account));
        });

        // Avisos da área da conta: congelamento para análise e pendências pedidas pela equipe.
        View::composer(['account.show', 'account.manage'], fn ($view) => $view->with([
            'accountFreeze' => auth()->check() ? AccountFreeze::activeFor((int) auth()->id()) : null,
            'pendingRequirements' => auth()->check() ? AccountRequirement::pending()->where('account_id', auth()->id())->orderBy('due_at')->get() : collect(),
        ]));

        // Mundo principal para as páginas que ainda mostram um mundo só (até terem seletor de mundo).
        View::composer([
            'account.show', 'bazaar.bid', 'bazaar.index', 'bazaar.show', 'characters.show', 'components.guild-war.card',
            'deaths.index', 'guilds.create', 'guilds.index', 'guilds.show', 'highscores.index', 'pages.bans',
            'pages.download', 'pages.killstats',
        ], fn ($view) => $view->with('gameWorld', Worlds::default()));

        // Avisos do topo do site no ar (da agenda e os escritos pela equipe), menos os que o jogador fechou (cookie gravado pelo app.js).
        View::composer('layouts.app', function ($view) {
            $dismissed = array_slice(array_filter(explode(',', (string) request()->cookie(SiteNotice::DISMISS_COOKIE)),
                fn (string $key) => preg_match('/^e?\d+-\d+$/', $key) === 1), 0, 20);
            try {
                $view->with('siteNotices', [...ScheduledEvent::notices($dismissed), ...SiteNotice::visible($dismissed)]);
            } catch (Throwable) {
                $view->with('siteNotices', []);
            }
        });

        // Dados do servidor para o layout (barra superior e widgets laterais).
        // Cache curto e tolerante a falha: se o banco do jogo estiver fora, o site continua no ar.
        View::composer('layouts.app', function ($view) {
            $view->with('server', Cache::remember('server.widgets', 30, function () {
                try {
                    return [
                        'online' => PlayerOnline::count(),
                        // Só dados simples: o cache não deserializa models Eloquent.
                        'creature' => $this->boosted(BoostedCreature::orderByDesc('date')->first()),
                        'boss' => $this->boosted(BoostedBoss::orderByDesc('date')->first()),
                        'db_ok' => true,
                    ];
                } catch (Throwable) {
                    return ['online' => null, 'creature' => null, 'boss' => null, 'db_ok' => false];
                }
            }));
        });
    }
}
