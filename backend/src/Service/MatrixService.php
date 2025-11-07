<?php

namespace App\Service;

use App\Entity\User;
use App\Util\MatrixFilter;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\RichText\RichText;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Chart\Chart;
use PhpOffice\PhpSpreadsheet\Chart\DataSeries;
use PhpOffice\PhpSpreadsheet\Chart\DataSeriesValues;
use PhpOffice\PhpSpreadsheet\Chart\PlotArea;
use PhpOffice\PhpSpreadsheet\Chart\Title;


class MatrixService
{
    private SkillService $skillService;
    private UserService $userService;
    private DepartmentService $departmentService;
    private CompetencyService $competencyService;
    private UserCompetencyScoreService $userCompetencyScoreService;

    public function __construct(SkillService $skillService, UserService $userService, DepartmentService $departmentService, CompetencyService $competencyService, UserCompetencyScoreService $userCompetencyScoreService)
    {
        $this->skillService = $skillService;
        $this->userService = $userService;
        $this->departmentService = $departmentService;
        $this->competencyService = $competencyService;
        $this->userCompetencyScoreService = $userCompetencyScoreService;
    }

    public function getMatrixForDepartment(int $departmentId, array $filterParams = []): array
    {
        $department = $this->departmentService->getDepartmentById($departmentId);
        if ($department === null) {
            throw new \DomainException('Department not found');
        }

        $users = $this->userService->getUsersByDepartment($department);
        $competencies = $this->competencyService->getCompetenciesByDepartment($department);

        $competencyData = array_map(fn($c) => [
            'id' => $c->getId(),
            'name' => $c->getName(),
            'skills' => array_map(fn($s) => [
                'id' => $s->getId(),
                'name' => $s->getName(),
            ], $c->getSkills()->toArray()),
        ], $competencies);

        $userData = [];
        foreach ($users as $user) {
            $userScores = [];
            foreach ($competencies as $competency) {
                $skills = $this->skillService->getSkillScoreByUserAndCompetencyForMatrix($user, $competency);
                $scores = [];
                $totalManual = 0;
                $totalAuto = 0;
                $countManual = 0;
                $countAuto = 0;

                foreach ($skills as $item) {
                    $skillId = $item['skill']['id'];
                    $score = $item['score'];
                    $manual = $score ? $score['lead_mark'] : null;
                    $auto = $score ? $score['score'] : null;
                    $dynamics = $score['dynamics'] ?? null;
                    $manualDynamics = $score['manual_dynamics'] ?? null;

                    if ($manual !== null) {
                        $totalManual += $manual;
                        $countManual++;
                    }
                    if ($auto !== null) {
                        $totalAuto += $auto;
                        $countAuto++;
                    }

                    $scores[] = [
                        'skillId' => $skillId,
                        'manual' => $manual !== null ? round($manual, 1) : '-',
                        'auto' => $auto !== null ? round($auto, 1) : '-',
                        'dynamics' => $dynamics === true ? 'true' : ($dynamics === false ? 'false' : '-'),
                        'manualDynamics' => $manualDynamics === true ? 'true' : ($manualDynamics === false ? 'false' : '-')
                    ];
                }

                $userCompetencyScore = $this->userCompetencyScoreService->getUserCompetencyScoreByUserAndCompetency($user, $competency);
                $userDynamics = $userCompetencyScore ? $userCompetencyScore->isDynamicsGood() : null;
                $userManualDynamics = $userCompetencyScore ? $userCompetencyScore->isManualDynamics() : null;

                $userScores[$competency->getId()] = array_merge($scores, [[
                    'total' => true,
                    'manual' => $countManual > 0 ? round($totalManual / $countManual, 1) : '-',
                    'auto' => $countAuto > 0 ? round($totalAuto / $countAuto, 1) : '-',
                    'dynamics' => $userDynamics === true ? 'true' : ($userDynamics === false ? 'false' : '-'),
                    'manualDynamics' => $userManualDynamics === true ? 'true' : ($userManualDynamics === false ? 'false' : '-')
                ]]);
            }

            $userData[] = [
                'id' => $user->getId(),
                'name' => $user->getFullName() ?? $user->getEmail(),
                'scores' => $userScores,
            ];
        }
        $leadName = ($department->getLead() === null) ? " " : $department->getLead()->getFullName();
        $header = [
            'departmentName' => $department->getName(),
            'leadName' => $leadName,
            'totalUsersInDepartment' => count($users),
            'totalUsersInTable' => count($userData),
            'totalCompetenciesInDepartment' => count($competencies),
            'totalCompetenciesInTable' => count($competencyData),
        ];

        $data = [
            'header' => $header,
            'competencies' => $competencyData,
            'users' => $userData,
        ];

        if (!empty($filterParams['competencyIds'])) {
            $filter = new MatrixFilter();
            $data = $filter->filterByCompetencies($data, $filterParams['competencyIds']);
        }
        if (!empty($filterParams['scoreType'])) {
            $filter = new MatrixFilter();
            $data = $filter->filterByScores($data, $filterParams['scoreType']);
        }
        if (!empty($filterParams['userIds'])) {
            $filter = new MatrixFilter();
            $data = $filter->filterByUsers($data, $filterParams['userIds']);
        }

        return $data;
    }

    public function getMatrixForDepartmentsByIds(array $requestData): array
    {
        $responses = [];

        foreach ($requestData as $departmentId => $filterParams) {
            $competencyIds = $filterParams['competencies'] ?? [];
            $scoreType = $filterParams['scoreType'] ?? null;
            $userIds = $filterParams['users'] ?? [];

            $competencyIds = array_map('intval', $competencyIds);
            $userIds = array_map('intval', $userIds);

            $filterParams = [
                'competencyIds' => $competencyIds,
                'scoreType' => $scoreType,
                'userIds' => $userIds,
            ];

            try {
                $matrix = $this->getMatrixForDepartment($departmentId, $filterParams);
                $responses[$departmentId] = $matrix;
            } catch (\DomainException $e) {
                $responses[$departmentId] = ['message' => $e->getMessage()];
            }
        }

        return $responses;
    }

    public function exportMatrixToExcel(array $requestData, string $filePath): void
    {
        $responses = $this->getMatrixForDepartmentsByIds($requestData);

        $spreadsheet = new Spreadsheet();
        $sheetIndex = 0;

        $labelsMap = [
            'departmentName' => 'Отдел',
            'leadName' => 'Руководитель',
            'totalUsersInDepartment' => 'Всего сотрудников в отделе',
            'totalUsersInTable' => 'Сотрудников в таблице',
            'totalCompetenciesInDepartment' => 'Всего компетенций в отделе',
            'totalCompetenciesInTable' => 'Компетенций в таблице',
        ];

        foreach ($responses as $departmentId => $data) {
            if ($sheetIndex === 0) {
                $sheet = $spreadsheet->getActiveSheet();
            } else {
                $sheet = $spreadsheet->createSheet($sheetIndex);
            }

            $sheetTitle = $data['header']['departmentName'] ?? "Dept {$departmentId}";
            $sheet->setTitle(mb_substr($sheetTitle, 0, 30));

            $row = 1;

            $headerStyleGray = [
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'F5F5F5'],
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => '000000'],
                    ],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_LEFT,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => '000000'],
                ],
            ];

            $headerData = $data['header'] ?? [];
            foreach ($headerData as $label => $value) {
                $labelRu = $labelsMap[$label] ?? $label;
                $sheet->setCellValue("A{$row}", $labelRu);
                $sheet->setCellValue("B{$row}", $value);
                $sheet->getStyle("A{$row}:B{$row}")->applyFromArray($headerStyleGray);
                $row++;
            }

            $row++;

            $sheet->mergeCells("A{$row}:A" . ($row + 1));
            $sheet->mergeCells("B{$row}:B" . ($row + 1));
            $sheet->setCellValue("A{$row}", 'Пользователь');
            $sheet->setCellValue("B{$row}", 'Тип оценки');
            $sheet->getStyle("A{$row}:B" . ($row + 1))->applyFromArray($headerStyleGray);

            $colIndex = 3;
            $itogoCols = [];

            $rowHeaderStart = $row;
            $row += 2;

            foreach ($data['competencies'] as $competency) {
                $skills = $competency['skills'] ?? [];
                $colSpan = count($skills) + 1;
                $start = Coordinate::stringFromColumnIndex($colIndex);
                $end = Coordinate::stringFromColumnIndex($colIndex + $colSpan - 1);

                $sheet->mergeCells("{$start}{$rowHeaderStart}:{$end}{$rowHeaderStart}");
                $sheet->setCellValue("{$start}{$rowHeaderStart}", $competency['name']);
                $sheet->getStyle("{$start}{$rowHeaderStart}:{$end}{$rowHeaderStart}")->applyFromArray($headerStyleGray);
                $rowHeaderStartPlusOne = $rowHeaderStart+1;
                foreach ($skills as $skill) {
                    $colLetter = Coordinate::stringFromColumnIndex($colIndex);
                    $sheet->setCellValue("{$colLetter}{$rowHeaderStartPlusOne}", $skill['name']);
                    $colIndex++;
                }
                $colLetter = Coordinate::stringFromColumnIndex($colIndex);
                $sheet->setCellValue("{$colLetter}{$rowHeaderStartPlusOne}", 'Итого');
                $itogoCols[] = $colLetter;
                $colIndex++;
            }

            $sheet->getStyle("C" . ($rowHeaderStart + 1) . ":" . Coordinate::stringFromColumnIndex($colIndex - 1) . ($rowHeaderStart + 1))->applyFromArray([
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'F7F7F7'],
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => '000000'],
                    ],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ]);

            $row = $rowHeaderStart + 2;
            foreach ($data['users'] as $user) {
                $startRowUser = $row;

                $hasManual = false;
                $hasAuto = false;
                foreach ($data['competencies'] as $competency) {
                    $compId = $competency['id'];
                    $scores = $user['scores'][$compId] ?? [];
                    foreach ($scores as $item) {
                        if (array_key_exists('manual', $item)) $hasManual = true;
                        if (array_key_exists('auto', $item)) $hasAuto = true;
                    }
                }

                $numRows = ($hasManual ? 1 : 0) + ($hasAuto ? 1 : 0);
                if ($numRows === 0) continue;

                $sheet->mergeCells("A{$startRowUser}:A" . ($startRowUser + $numRows - 1));
                $sheet->setCellValue("A{$startRowUser}", $user['name']);

                if ($hasManual) {
                    $sheet->setCellValue("B{$row}", 'Руч');
                    $col = 3;
                    foreach ($data['competencies'] as $competency) {
                        $compId = $competency['id'];
                        $skills = $competency['skills'] ?? [];
                        $scores = $user['scores'][$compId] ?? [];
                        $skillMap = [];
                        foreach ($scores as $item) {
                            if (isset($item['skillId']) && array_key_exists('manual', $item)) {
                                $skillMap[$item['skillId']] = [
                                    'value' => $item['manual'],
                                    'dynamics' => $item['manualDynamics'] ?? null
                                ];
                            }
                        }
                        $totalItem = null;
                        foreach ($scores as $item) {
                            if (!empty($item['total'])) {
                                $totalItem = $item;
                                break;
                            }
                        }
                        foreach ($skills as $skill) {
                            $dataForSkill = $skillMap[$skill['id']] ?? null;
                            $val = $dataForSkill['value'] ?? null;
                            $dynamics = $dataForSkill['dynamics'] ?? null;
                            $colLetter = Coordinate::stringFromColumnIndex($col);

                            if ($val !== null && $val !== "-") {
                                $symbol = match ($dynamics) {
                                    "true" => "▲",
                                    "false" => "▼",
                                    "-" => "▬",
                                    default => "▬"
                                };

                                $richText = new RichText();
                                $richText->createText((string)$val);

                                if ($symbol === "▲") {
                                    $triangle = $richText->createTextRun($symbol);
                                    $triangle->getFont()->getColor()->setRGB('32CD32');
                                } elseif ($symbol === "▼") {
                                    $triangle = $richText->createTextRun($symbol);
                                    $triangle->getFont()->getColor()->setRGB('FF0000');
                                } else {
                                    $richText->createTextRun($symbol);
                                }

                                $sheet->setCellValue("{$colLetter}{$row}", $richText);
                            } elseif ($val === "-") {
                                $sheet->setCellValue("{$colLetter}{$row}", "-");
                            }
                            $col++;
                        }

                        $itogoColLetter = Coordinate::stringFromColumnIndex($col);
                        $itogoValue = $totalItem['manual'] ?? null;
                        $itogoDynamics = $totalItem['manualDynamics'] ?? null;

                        if ($itogoValue !== null && $itogoValue !== "-") {
                            $symbol = match ($itogoDynamics) {
                                "true" => "▲",
                                "false" => "▼",
                                "-" => "▬",
                                default => "▬"
                            };

                            $richText = new RichText();
                            $richText->createText((string)$itogoValue);

                            if ($symbol === "▲") {
                                $triangle = $richText->createTextRun($symbol);
                                $triangle->getFont()->getColor()->setRGB('32CD32');
                            } elseif ($symbol === "▼") {
                                $triangle = $richText->createTextRun($symbol);
                                $triangle->getFont()->getColor()->setRGB('FF0000');
                            } else {
                                $richText->createTextRun($symbol);
                            }

                            $sheet->setCellValue("{$itogoColLetter}{$row}", $richText);
                        } elseif ($itogoValue === "-") {
                            $sheet->setCellValue("{$itogoColLetter}{$row}", "-");
                        }
                        $col++;
                    }
                    $row++;
                }

                if ($hasAuto) {
                    $sheet->setCellValue("B{$row}", 'Авт');
                    $col = 3;
                    foreach ($data['competencies'] as $competency) {
                        $compId = $competency['id'];
                        $skills = $competency['skills'] ?? [];
                        $scores = $user['scores'][$compId] ?? [];
                        $skillMap = [];
                        foreach ($scores as $item) {
                            if (isset($item['skillId']) && array_key_exists('auto', $item)) {
                                $skillMap[$item['skillId']] = [
                                    'value' => $item['auto'],
                                    'dynamics' => $item['dynamics'] ?? null
                                ];
                            }
                        }
                        $totalItem = null;
                        foreach ($scores as $item) {
                            if (!empty($item['total'])) $totalItem = $item;
                        }
                        foreach ($skills as $skill) {
                            $dataForSkill = $skillMap[$skill['id']] ?? null;
                            $val = $dataForSkill['value'] ?? null;
                            $dynamics = $dataForSkill['dynamics'] ?? null;
                            $colLetter = Coordinate::stringFromColumnIndex($col);

                            if ($val !== null && $val !== "-") {
                                $symbol = match ($dynamics) {
                                    "true" => "▲",
                                    "false" => "▼",
                                    "-" => "▬",
                                    default => "▬"
                                };

                                $richText = new RichText();
                                $richText->createText((string)$val);

                                if ($symbol === "▲") {
                                    $triangle = $richText->createTextRun($symbol);
                                    $triangle->getFont()->getColor()->setRGB('32CD32');
                                } elseif ($symbol === "▼") {
                                    $triangle = $richText->createTextRun($symbol);
                                    $triangle->getFont()->getColor()->setRGB('FF0000');
                                } else {
                                    $richText->createTextRun($symbol);
                                }

                                $sheet->setCellValue("{$colLetter}{$row}", $richText);
                            } elseif ($val === "-") {
                                $sheet->setCellValue("{$colLetter}{$row}", "-");
                            }
                            $col++;
                        }
                        $itogoColLetter = Coordinate::stringFromColumnIndex($col);
                        $itogoValue = $totalItem['auto'] ?? null;
                        $itogoDynamics = $totalItem['dynamics'] ?? null;
                        if ($itogoValue !== null && $itogoValue !== "-") {
                            $symbol = match ($itogoDynamics) {
                                "true" => "▲",
                                "false" => "▼",
                                "-" => "▬",
                                default => "▬"
                            };

                            $richText = new RichText();
                            $richText->createText((string)$itogoValue);

                            if ($symbol === "▲") {
                                $triangle = $richText->createTextRun($symbol);
                                $triangle->getFont()->getColor()->setRGB('32CD32');
                            } elseif ($symbol === "▼") {
                                $triangle = $richText->createTextRun($symbol);
                                $triangle->getFont()->getColor()->setRGB('FF0000');
                            } else {
                                $richText->createTextRun($symbol);
                            }

                            $sheet->setCellValue("{$itogoColLetter}{$row}", $richText);
                        } elseif ($itogoValue === "-") {
                            $sheet->setCellValue("{$itogoColLetter}{$row}", "-");
                        }
                        $col++;
                    }
                    $row++;
                }
                $sheet->getStyle("A{$startRowUser}:" . Coordinate::stringFromColumnIndex($colIndex - 1) . ($row - 1))
                    ->getBorders()
                    ->getBottom()
                    ->setBorderStyle(Border::BORDER_THIN)
                    ->setColor(new Color('000000'));

                $lastRowUser = $row - 1;
                $sheet->getStyle("B{$startRowUser}:B{$lastRowUser}")->applyFromArray([
                    'borders' => [
                        'left' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => '000000'],
                        ],
                        'right' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => '000000'],
                        ],
                    ],
                ]);

                foreach ($itogoCols as $colLetter) {
                    $sheet->getStyle("{$colLetter}{$rowHeaderStartPlusOne}:{$colLetter}" . ($row - 1))->applyFromArray([
                        'fill' => [
                            'fillType' => Fill::FILL_SOLID,
                            'startColor' => ['rgb' => 'C6EFCE'],
                        ],
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => Border::BORDER_THIN,
                                'color' => ['rgb' => '000000'],
                            ],
                        ],
                    ]);
                }

                for ($c = 1; $c <= $colIndex; $c++) {
                    $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($c))->setAutoSize(true);
                }

                $sheetIndex++;
            }

            $writer = new Xlsx($spreadsheet);
            $writer->save($filePath);
        }
    }


    public function exportUserReportToExcel(User $user, string $filePath): void
    {
        $userInfo = $this->userService->getUserReport($user);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle("Отчет");
        $sheetTitle = $sheet->getTitle();

        $row = 1;
        $sheet->setCellValue("A{$row}", "Сотрудник:");
        $sheet->setCellValue("B{$row}", $userInfo['fullName']);
        $row++;

        $sheet->setCellValue("A{$row}", "Email:");
        $sheet->setCellValue("B{$row}", $userInfo['email']);
        $row++;

        $sheet->setCellValue("A{$row}", "Отдел:");
        $sheet->setCellValue("B{$row}", $userInfo['department']);
        $row++;

        $sheet->setCellValue("A{$row}", "Должность:");
        $sheet->setCellValue("B{$row}", $userInfo['position']);

        $row += 2;

        foreach ($userInfo['competency_groups'] as $groupName => $competencies) {
            $startRow = $row;

            $sheet->setCellValue("A{$row}", "Группа: {$groupName}");
            $row++;

            $sheet->setCellValue("A{$row}", "Компетенция");
            $sheet->setCellValue("B{$row}", "Балл");
            $row++;

            if (!empty($competencies)) {
                foreach ($competencies as $competencyName => $score) {
                    $sheet->setCellValue("A{$row}", $competencyName);
                    $sheet->setCellValue("B{$row}", $score ?? "-");
                    $row++;
                }
            } else {
                $sheet->setCellValue("A{$row}", "(нет данных)");
                $sheet->setCellValue("B{$row}", "-");
                $row++;
            }

            $endRow = $row - 1;

            if (!empty($competencies)) {
                $categoryRange = "'{$sheetTitle}'!A" . ($startRow + 2) . ":A{$endRow}";
                $valueRange = "'{$sheetTitle}'!B" . ($startRow + 2) . ":B{$endRow}";

                $categories = [new DataSeriesValues('String', $categoryRange, null, ($endRow - $startRow))];
                $values = [new DataSeriesValues('Number', $valueRange, null, ($endRow - $startRow))];

                $series = new DataSeries(
                    DataSeries::TYPE_BARCHART,
                    DataSeries::GROUPING_CLUSTERED,
                    range(0, count($values) - 1),
                    [],
                    $categories,
                    $values
                );
                $series->setPlotDirection(DataSeries::DIRECTION_COL);

                $plotArea = new PlotArea(null, [$series]);
                $title = new Title("Диаграмма: {$groupName}");

                $chart = new Chart('chart_' . md5($groupName), $title, null, $plotArea);

                $chartHeight = 12;
                $chart->setTopLeftPosition("D{$startRow}");
                $chart->setBottomRightPosition("H" . ($startRow + $chartHeight));
                $chart->setPlotArea(new PlotArea(null, [$series]));

                $sheet->addChart($chart);

                $row = $startRow + $chartHeight + 2;
            } else {
                $row += 2;
            }
        }

        foreach (range('A', 'H') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        $headerStyleGray = [
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'F5F5F5'],
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_LEFT,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'font' => [
                'bold' => true,
                'color' => ['rgb' => '000000'],
            ],
        ];
        $sheet->getStyle("A1:B4")->applyFromArray($headerStyleGray);
        $writer = new Xlsx($spreadsheet);
        $writer->setIncludeCharts(true);
        $writer->save($filePath);
    }
}
