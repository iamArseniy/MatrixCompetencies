<?php

namespace App\Util;

class MatrixFilter
{
    public function filterByCompetencies(array $matrixData, array $competencyIds): array
    {
        $filteredCompetencies = array_filter($matrixData['competencies'], function ($competency) use ($competencyIds) {
            return in_array($competency['id'], $competencyIds);
        });

        $filteredUsers = array_map(function ($user) use ($filteredCompetencies) {
            $userScores = [];
            foreach ($filteredCompetencies as $competency) {
                if (isset($user['scores'][$competency['id']])) {
                    $userScores[$competency['id']] = $user['scores'][$competency['id']];
                }
            }
            return [
                'id' => $user['id'],
                'name' => $user['name'],
                'scores' => $userScores,
            ];
        }, $matrixData['users']);

        $matrixData['header']['totalCompetenciesInTable'] = count($filteredCompetencies);
        $matrixData['header']['totalUsersInTable'] = count($filteredUsers);
        return [
            'header' => $matrixData['header'],
            'competencies' => array_values($filteredCompetencies),
            'users' => array_values($filteredUsers),
        ];
    }

    public function filterByScores(array $matrixData, string $scoreType): array
    {
        $filteredUsers = array_map(function ($user) use ($scoreType) {
            $userScores = [];
            foreach ($user['scores'] as $competencyId => $scores) {
                $filteredScores = array_map(function ($score) use ($scoreType) {
                    $filteredScore = [];

                    if (isset($score['skillId'])) {
                        $filteredScore['skillId'] = $score['skillId'];
                    }

                    if (isset($score['total']) && $score['total'] === true) {
                        $filteredScore['total'] = true;
                    }

                    if ($scoreType === 'manual') {
                        $filteredScore['manual'] = $score['manual'] ?? '-';
                        $filteredScore['manualDynamics'] = $score['manualDynamics'] ?? '-';
                    } elseif ($scoreType === 'auto') {
                        $filteredScore['auto'] = $score['auto'] ?? '-';
                        $filteredScore['dynamics'] = $score['dynamics'] ?? '-';
                    }


                    return $filteredScore;
                }, $scores);

                if (!empty($filteredScores)) {
                    $userScores[$competencyId] = array_values($filteredScores);
                }
            }
            return [
                'id' => $user['id'],
                'name' => $user['name'],
                'scores' => $userScores,
            ];
        }, $matrixData['users']);

        return [
            'header' => $matrixData['header'],
            'competencies' => $matrixData['competencies'],
            'users' => array_values($filteredUsers),
        ];
    }


    public function filterByUsers(array $matrixData, array $userIds): array
    {
        $filteredUsers = array_filter($matrixData['users'], function ($user) use ($userIds) {
            return in_array($user['id'], $userIds);
        });
        $matrixData['header']['totalUsersInTable'] = count($filteredUsers);

        return [
            'header' => $matrixData['header'],
            'competencies' => $matrixData['competencies'],
            'users' => array_values($filteredUsers),
        ];
    }
}

