<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;

abstract class TestCase extends BaseTestCase
{
    /**
     * As migrations do Canary rodam uma vez por processo no SQLite em memória; incluir a conexão `canary`
     * mantém esse banco entre os testes e desfaz os dados de cada teste (rollback).
     */
    protected array $connectionsToTransact = [null, 'canary'];

    /** Personagens-modelo de cada vocação, como no schema.sql do Canary (CharacterCreator copia deles). */
    protected function vocationSamples(int $accountId): void
    {
        foreach (['Sorcerer' => 1, 'Druid' => 2, 'Paladin' => 3, 'Knight' => 4, 'Monk' => 9] as $name => $vocation) {
            DB::connection('canary')->table('players')->insert([
                'name' => "{$name} Sample", 'account_id' => $accountId, 'level' => 8, 'vocation' => $vocation,
                'health' => 185, 'healthmax' => 185, 'experience' => 4200, 'mana' => 90, 'manamax' => 90,
                'town_id' => 8, 'cap' => 470, 'sex' => 1, 'looktype' => 129, 'conditions' => '',
            ]);
        }
    }
}
