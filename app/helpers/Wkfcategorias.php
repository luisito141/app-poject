<?php

namespace App\Helpers;

class WkfCategorias
{
    public static function all()
    {
        return [
            'master' => [
                // Agrega más según lo necesites
            ],
            'senior' => [
                ['nombre' => 'SENIOR KUMITE MAS -67KG', 'edad' => '21+', 'genero' => 'MAS', 'modalidad' => 'KUMITE', 'subdivision' => '-67KG'],
                ['nombre' => 'SENIOR KUMITE MAS -60KG', 'edad' => '21+', 'genero' => 'MAS', 'modalidad' => 'KUMITE', 'subdivision' => '-60KG'],
                ['nombre' => 'SENIOR KUMITE MAS -75KG', 'edad' => '21+', 'genero' => 'MAS', 'modalidad' => 'KUMITE', 'subdivision' => '-75KG'],
                ['nombre' => 'SENIOR KUMITE MAS +84KG', 'edad' => '21+', 'genero' => 'MAS', 'modalidad' => 'KUMITE', 'subdivision' => '+84KG'],
                ['nombre' => 'SENIOR KUMITE MAS -84KG', 'edad' => '21+', 'genero' => 'MAS', 'modalidad' => 'KUMITE', 'subdivision' => '-84KG'],
                ['nombre' => 'SENIOR KUMITE FEM -68KG', 'edad' => '21+', 'genero' => 'FEM', 'modalidad' => 'KUMITE', 'subdivision' => '-68KG'],
                ['nombre' => 'SENIOR KUMITE FEM -61KG', 'edad' => '21+', 'genero' => 'FEM', 'modalidad' => 'KUMITE', 'subdivision' => '-61KG'],
                ['nombre' => 'SENIOR KUMITE FEM -55KG', 'edad' => '21+', 'genero' => 'FEM', 'modalidad' => 'KUMITE', 'subdivision' => '-55KG'],
                ['nombre' => 'SENIOR KUMITE FEM -50KG', 'edad' => '21+', 'genero' => 'FEM', 'modalidad' => 'KUMITE', 'subdivision' => '-50KG'],
                ['nombre' => 'SENIOR KUMITE FEM +68KG', 'edad' => '21+', 'genero' => 'FEM', 'modalidad' => 'KUMITE', 'subdivision' => '+68KG'],
                ['nombre' => 'SENIOR KATA MAS', 'edad' => '18+', 'genero' => 'MAS', 'modalidad' => 'KATA'],
                ['nombre' => 'SENIOR KATA MAS', 'edad' => '18+', 'genero' => 'FEM', 'modalidad' => 'KATA'],

                // Agrega más según lo necesites
            ],
             'U21' => [
                ['nombre' => 'U21 KUMITE MAS -67KG', 'edad' => '18 - 21', 'genero' => 'MAS', 'modalidad' => 'KUMITE', 'subdivision' => '-67KG'],
                ['nombre' => 'U21 KUMITE MAS -60KG', 'edad' => '18 - 21', 'genero' => 'MAS', 'modalidad' => 'KUMITE', 'subdivision' => '-60KG'],
                ['nombre' => 'U21 KUMITE MAS -75KG', 'edad' => '18 - 21', 'genero' => 'MAS', 'modalidad' => 'KUMITE', 'subdivision' => '-75KG'],
                ['nombre' => 'U21 KUMITE MAS +84KG', 'edad' => '18 - 21', 'genero' => 'MAS', 'modalidad' => 'KUMITE', 'subdivision' => '+84KG'],
                ['nombre' => 'U21 KUMITE MAS -84KG', 'edad' => '18 - 21', 'genero' => 'MAS', 'modalidad' => 'KUMITE', 'subdivision' => '-84KG'],
                ['nombre' => 'U21 KUMITE FEM -68KG', 'edad' => '18 - 21', 'genero' => 'FEM', 'modalidad' => 'KUMITE', 'subdivision' => '-68KG'],
                ['nombre' => 'U21 KUMITE FEM -61KG', 'edad' => '18 - 21', 'genero' => 'FEM', 'modalidad' => 'KUMITE', 'subdivision' => '-61KG'],
                ['nombre' => 'U21 KUMITE FEM -55KG', 'edad' => '18 - 21', 'genero' => 'FEM', 'modalidad' => 'KUMITE', 'subdivision' => '-55KG'],
                ['nombre' => 'U21 KUMITE FEM -50KG', 'edad' => '18 - 21', 'genero' => 'FEM', 'modalidad' => 'KUMITE', 'subdivision' => '-50KG'],
                ['nombre' => 'U21 KUMITE FEM +68KG', 'edad' => '18 - 21', 'genero' => 'FEM', 'modalidad' => 'KUMITE', 'subdivision' => '+68KG'],
                ['nombre' => 'U21 KATA FEM', 'edad' => '16-17', 'genero' => 'FEM', 'modalidad' => 'KATA'],
                ['nombre' => 'U21 KATA FEM', 'edad' => '16-17', 'genero' => 'FEM', 'modalidad' => 'KATA'],
                // etc.
            ],
            'junior' => [
                ['nombre' => 'JUNIOR KUMITE MAS -67KG', 'edad' => '16 - 17', 'genero' => 'MAS', 'modalidad' => 'KUMITE', 'subdivision' => '-67KG'],
                ['nombre' => 'JUNIOR KUMITE MAS -60KG', 'edad' => '16 - 17', 'genero' => 'MAS', 'modalidad' => 'KUMITE', 'subdivision' => '-60KG'],
                ['nombre' => 'JUNIOR KUMITE MAS -75KG', 'edad' => '16 - 17', 'genero' => 'MAS', 'modalidad' => 'KUMITE', 'subdivision' => '-75KG'],
                ['nombre' => 'JUNIOR KUMITE MAS +84KG', 'edad' => '16 - 17', 'genero' => 'MAS', 'modalidad' => 'KUMITE', 'subdivision' => '+84KG'],
                ['nombre' => 'JUNIOR KUMITE MAS -84KG', 'edad' => '16 - 17', 'genero' => 'MAS', 'modalidad' => 'KUMITE', 'subdivision' => '-84KG'],
                ['nombre' => 'JUNIOR KUMITE FEM -68KG', 'edad' => '16 - 17', 'genero' => 'FEM', 'modalidad' => 'KUMITE', 'subdivision' => '-68KG'],
                ['nombre' => 'JUNIOR KUMITE FEM -61KG', 'edad' => '16 - 17', 'genero' => 'FEM', 'modalidad' => 'KUMITE', 'subdivision' => '-61KG'],
                ['nombre' => 'JUNIOR KUMITE FEM -55KG', 'edad' => '16 - 17', 'genero' => 'FEM', 'modalidad' => 'KUMITE', 'subdivision' => '-55KG'],
                ['nombre' => 'JUNIOR KUMITE FEM -50KG', 'edad' => '16 - 17', 'genero' => 'FEM', 'modalidad' => 'KUMITE', 'subdivision' => '-50KG'],
                ['nombre' => 'JUNIOR KUMITE FEM +68KG', 'edad' => '16 - 17', 'genero' => 'FEM', 'modalidad' => 'KUMITE', 'subdivision' => '+68KG'],
                ['nombre' => 'JUNIOR KATA FEM', 'edad' => '16-17', 'genero' => 'FEM', 'modalidad' => 'KATA'],
                ['nombre' => 'JUNIOR KATA FEM', 'edad' => '16-17', 'genero' => 'FEM', 'modalidad' => 'KATA'],
                // etc.
            ],
             'cadete' => [
                ['nombre' => 'CADETE KUMITE MAS -67KG', 'edad' => '14 - 15', 'genero' => 'MAS', 'modalidad' => 'KUMITE', 'subdivision' => '-67KG'],
                ['nombre' => 'CADETE KUMITE MAS -60KG', 'edad' => '14 - 15', 'genero' => 'MAS', 'modalidad' => 'KUMITE', 'subdivision' => '-60KG'],
                ['nombre' => 'CADETE KUMITE MAS -75KG', 'edad' => '14 - 15', 'genero' => 'MAS', 'modalidad' => 'KUMITE', 'subdivision' => '-75KG'],
                ['nombre' => 'CADETE KUMITE MAS +84KG', 'edad' => '14 - 15', 'genero' => 'MAS', 'modalidad' => 'KUMITE', 'subdivision' => '+84KG'],
                ['nombre' => 'CADETE KUMITE MAS -84KG', 'edad' => '14 - 15', 'genero' => 'MAS', 'modalidad' => 'KUMITE', 'subdivision' => '-84KG'],
                ['nombre' => 'CADETE KUMITE FEM -68KG', 'edad' => '14 - 15', 'genero' => 'FEM', 'modalidad' => 'KUMITE', 'subdivision' => '-68KG'],
                ['nombre' => 'CADETE KUMITE FEM -61KG', 'edad' => '14 - 15', 'genero' => 'FEM', 'modalidad' => 'KUMITE', 'subdivision' => '-61KG'],
                ['nombre' => 'CADETE KUMITE FEM -55KG', 'edad' => '14 - 15', 'genero' => 'FEM', 'modalidad' => 'KUMITE', 'subdivision' => '-55KG'],
                ['nombre' => 'CADETE KUMITE FEM -50KG', 'edad' => '14 - 15', 'genero' => 'FEM', 'modalidad' => 'KUMITE', 'subdivision' => '-50KG'],
                ['nombre' => 'CADETE KUMITE FEM +68KG', 'edad' => '14 - 15', 'genero' => 'FEM', 'modalidad' => 'KUMITE', 'subdivision' => '+68KG'],
                ['nombre' => 'CADETE KATA FEM', 'edad' => '16-17', 'genero' => 'FEM', 'modalidad' => 'KATA'],
                ['nombre' => 'CADETE KATA FEM', 'edad' => '16-17', 'genero' => 'FEM', 'modalidad' => 'KATA'],
                // etc.
            ],
             'U14' => [
                ['nombre' => 'U14 KUMITE MAS -67KG', 'edad' => '12 - 13', 'genero' => 'MAS', 'modalidad' => 'KUMITE', 'subdivision' => '-67KG'],
                ['nombre' => 'U14 KUMITE MAS -60KG', 'edad' => '12 - 13', 'genero' => 'MAS', 'modalidad' => 'KUMITE', 'subdivision' => '-60KG'],
                ['nombre' => 'U14 KUMITE MAS -75KG', 'edad' => '12 - 13', 'genero' => 'MAS', 'modalidad' => 'KUMITE', 'subdivision' => '-75KG'],
                ['nombre' => 'U14 KUMITE MAS +84KG', 'edad' => '12 - 13', 'genero' => 'MAS', 'modalidad' => 'KUMITE', 'subdivision' => '+84KG'],
                ['nombre' => 'U14 KUMITE MAS -84KG', 'edad' => '12 - 13', 'genero' => 'MAS', 'modalidad' => 'KUMITE', 'subdivision' => '-84KG'],
                ['nombre' => 'U14 KUMITE FEM -68KG', 'edad' => '12 - 13', 'genero' => 'FEM', 'modalidad' => 'KUMITE', 'subdivision' => '-68KG'],
                ['nombre' => 'U14 KUMITE FEM -61KG', 'edad' => '12 - 13', 'genero' => 'FEM', 'modalidad' => 'KUMITE', 'subdivision' => '-61KG'],
                ['nombre' => 'U14 KUMITE FEM -55KG', 'edad' => '12 - 13', 'genero' => 'FEM', 'modalidad' => 'KUMITE', 'subdivision' => '-55KG'],
                ['nombre' => 'U14 KUMITE FEM -50KG', 'edad' => '12 - 13', 'genero' => 'FEM', 'modalidad' => 'KUMITE', 'subdivision' => '-50KG'],
                ['nombre' => 'U14 KUMITE FEM +68KG', 'edad' => '12 - 13', 'genero' => 'FEM', 'modalidad' => 'KUMITE', 'subdivision' => '+68KG'],
                ['nombre' => 'U14 KATA FEM', 'edad' => '12-13', 'genero' => 'FEM', 'modalidad' => 'KATA'],
                ['nombre' => 'U14 KATA FEM', 'edad' => '12-13', 'genero' => 'FEM', 'modalidad' => 'KATA'],
                // etc.
            ],
            'U12' => [
                ['nombre' => 'U12 KUMITE MAS -67KG', 'edad' => '10 - 11', 'genero' => 'MAS', 'modalidad' => 'KUMITE', 'subdivision' => '-67KG'],
                ['nombre' => 'U12 KUMITE MAS -60KG', 'edad' => '10 - 11', 'genero' => 'MAS', 'modalidad' => 'KUMITE', 'subdivision' => '-60KG'],
                ['nombre' => 'U12 KUMITE MAS -75KG', 'edad' => '10 - 11', 'genero' => 'MAS', 'modalidad' => 'KUMITE', 'subdivision' => '-75KG'],
                ['nombre' => 'U12 KUMITE MAS +84KG', 'edad' => '10 - 11', 'genero' => 'MAS', 'modalidad' => 'KUMITE', 'subdivision' => '+84KG'],
                ['nombre' => 'U12 KUMITE MAS -84KG', 'edad' => '10 - 11', 'genero' => 'MAS', 'modalidad' => 'KUMITE', 'subdivision' => '-84KG'],
                ['nombre' => 'U12 KUMITE FEM -68KG', 'edad' => '10 - 11', 'genero' => 'FEM', 'modalidad' => 'KUMITE', 'subdivision' => '-68KG'],
                ['nombre' => 'U12 KUMITE FEM -61KG', 'edad' => '10 - 11', 'genero' => 'FEM', 'modalidad' => 'KUMITE', 'subdivision' => '-61KG'],
                ['nombre' => 'U12 KUMITE FEM -55KG', 'edad' => '10 - 11', 'genero' => 'FEM', 'modalidad' => 'KUMITE', 'subdivision' => '-55KG'],
                ['nombre' => 'U12 KUMITE FEM -50KG', 'edad' => '10 - 11', 'genero' => 'FEM', 'modalidad' => 'KUMITE', 'subdivision' => '-50KG'],
                ['nombre' => 'U12 KUMITE FEM +68KG', 'edad' => '10 - 11', 'genero' => 'FEM', 'modalidad' => 'KUMITE', 'subdivision' => '+68KG'],
                ['nombre' => 'U12 KATA FEM', 'edad' => '10 - 11', 'genero' => 'FEM', 'modalidad' => 'KATA'],
                ['nombre' => 'U12 KATA FEM', 'edad' => '10 - 11', 'genero' => 'FEM', 'modalidad' => 'KATA'],
                // etc.
            ],


        ];
    }

  public static function getSet(array $sets)
{
    $allSets = self::all(); // ← Cambiado: antes era config('wkf_categorias')
    $categorias = [];

    foreach ($sets as $set) {
        if (isset($allSets[$set])) {
            $categorias = array_merge($categorias, $allSets[$set]);
        }
    }

    return $categorias;
}

    public static function keys()
    {
        return array_keys(self::all());
    }
}
