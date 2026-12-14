<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Dimension;
use App\Models\Indicator;
use App\Models\ExpertWeight;

class BurnoutSeeder extends Seeder
{
    public function run(): void
    {
        $dimensions = [
            [
                'code' => 'D1',
                'name' => 'Exhaustion',
                'description' => 'Dimensi yang berkaitan dengan kelelahan energi fisik dan mental akibat pekerjaan.',
                'indicators' => [
                    [
                        'code' => 'G01',
                        'name' => 'Merasa kehabisan energi setelah menyelesaikan pekerjaan.',
                    ],
                    [
                        'code' => 'G02',
                        'name' => 'Merasa kesulitan mempertahankan stamina selama menjalankan pekerjaan.',
                    ],
                    [
                        'code' => 'G03',
                        'name' => 'Membutuhkan waktu pemulihan yang lebih lama setelah menjalani aktivitas pekerjaan.',
                    ],
                ],
            ],
            [
                'code' => 'D2',
                'name' => 'Mental Distance',
                'description' => 'Dimensi yang berkaitan dengan jarak mental, berkurangnya keterlibatan, dan sikap negatif terhadap pekerjaan.',
                'indicators' => [
                    [
                        'code' => 'G04',
                        'name' => 'Merasa kehilangan ketertarikan terhadap pekerjaan.',
                    ],
                    [
                        'code' => 'G05',
                        'name' => 'Merasa enggan memberikan usaha lebih dalam menyelesaikan pekerjaan.',
                    ],
                    [
                        'code' => 'G06',
                        'name' => 'Merasa pekerjaan yang dilakukan semakin kurang bermakna.',
                    ],
                    [
                        'code' => 'G07',
                        'name' => 'Merasa sinis terhadap dampak pekerjaan yang dilakukan bagi orang lain.',
                    ],
                ],
            ],
            [
                'code' => 'D3',
                'name' => 'Cognitive Impairment',
                'description' => 'Dimensi yang berkaitan dengan gangguan fungsi kognitif ketika menjalankan pekerjaan.',
                'indicators' => [
                    [
                        'code' => 'G08',
                        'name' => 'Kesulitan mempertahankan konsentrasi ketika bekerja.',
                    ],
                    [
                        'code' => 'G09',
                        'name' => 'Kesulitan mengingat informasi yang berkaitan dengan pekerjaan.',
                    ],
                    [
                        'code' => 'G10',
                        'name' => 'Kesulitan memproses informasi yang diterima ketika menjalankan pekerjaan.',
                    ],
                    [
                        'code' => 'G11',
                        'name' => 'Kesulitan mengambil keputusan terkait pekerjaan.',
                    ],
                ],
            ],
            [
                'code' => 'D4',
                'name' => 'Emotional Impairment',
                'description' => 'Dimensi yang berkaitan dengan gangguan pengelolaan emosi ketika menghadapi tuntutan pekerjaan.',
                'indicators' => [
                    [
                        'code' => 'G12',
                        'name' => 'Merasa kewalahan secara emosional ketika menghadapi tuntutan pekerjaan.',
                    ],
                    [
                        'code' => 'G13',
                        'name' => 'Kesulitan mengendalikan emosi ketika menghadapi masalah dalam pekerjaan.',
                    ],
                    [
                        'code' => 'G14',
                        'name' => 'Menjadi lebih sensitif terhadap komentar atau masukan terkait pekerjaan.',
                    ],
                    [
                        'code' => 'G15',
                        'name' => 'Mengalami kesulitan mengelola rasa frustrasi ketika pekerjaan tidak berjalan sesuai harapan.',
                    ],
                ],
            ],
        ];

        foreach ($dimensions as $dimensionData) {
            $indicators = $dimensionData['indicators'];

            unset($dimensionData['indicators']);

            $dimension = Dimension::updateOrCreate(
                ['code' => $dimensionData['code']],
                $dimensionData
            );

            foreach ($indicators as $indicatorData) {
                $indicator = Indicator::updateOrCreate(
                    ['code' => $indicatorData['code']],
                    [
                        'dimension_id' => $dimension->id,
                        'name' => $indicatorData['name'],
                    ]
                );

                ExpertWeight::firstOrCreate(
                    ['indicator_id' => $indicator->id],
                    ['weight' => 0]
                );
            }
        }
    }
}
