<?php

namespace Database\Seeders;

use App\Models\Answer;
use App\Models\Block;
use App\Models\ExamType;
use App\Models\Subblock;
use App\Models\TaskVariant;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VersionsSeeder extends Seeder
{
    use WithoutModelEvents;
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        DB::transaction(function(){
            ExamType::all()
            ->each(function(ExamType $type){
                $type->versions()->updateOrCreate(
                    [
                        'exam_type_id' => $type->id
                    ],
                    [
                        'amount' => $type->amount,
                        'duration' => $type->duration,
                        'valid_from' => now()->startOfCentury(),
                        'valid_to' => now()->endOfMillennium()
                    ]
                );
            });

            Block::all()
                ->each(function(Block $block){
                    $block->versions()->updateOrCreate(
                        [
                            'block_id' => $block->id
                        ],
                        [
                            'min_mark' => $block->min_mark,
                            'valid_from' => now()->startOfCentury(),
                            'valid_to' => now()->endOfMillennium()
                        ]
                    );
                });
            
            Subblock::all()
                ->each(function(Subblock $subblock){
                    $subblock->versions()->updateOrCreate(
                        [
                            'subblock_id' => $subblock->id
                        ],
                        [
                            'min_mark' => $subblock->min_mark,
                            'valid_from' => now()->startOfCentury(),
                            'valid_to' => now()->endOfMillennium()
                        ]
                    );
                });

            TaskVariant::query()
                ->chunkById(500, function ($taskVariants) {
                    foreach ($taskVariants as $taskVariant) {
                        $taskVariant->versions()->updateOrCreate(
                            [
                                'task_variant_id' => $taskVariant->id
                            ],
                            [
                                'content' => json_encode($taskVariant->content),
                                'valid_from' => now()->startOfCentury(),
                                'valid_to' => now()->endOfMillennium(),
                            ]
                        );
                    }
                });

            Answer::query()
                ->chunkById(500, function ($answers) {
                    foreach ($answers as $answer) {
                        $answer->versions()->updateOrCreate(
                            [
                                'answer_id' => $answer->id
                            ],
                            [
                                'content' => $answer->content,
                                'valid_from' => now()->startOfCentury(),
                                'valid_to' => now()->endOfMillennium(),
                            ]
                        );
                    }
                });
        });
    }
}