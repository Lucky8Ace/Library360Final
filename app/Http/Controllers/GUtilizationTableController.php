<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CirculationModel;
use App\Models\User;
use Carbon\Carbon;

class GUtilizationTableController extends Controller
{
    public function getUtilizationData()
    {
        try {
            // 1️⃣ Load all circulation records
            $circulations = CirculationModel::all();

            // 2️⃣ Map patron_id => year_level
            $users = User::pluck('year_level', 'patron_id')->toArray();

            // 3️⃣ Define grades and months
            $grades = [
                'Grade 1','Grade 2','Grade 3','Grade 4','Grade 5','Grade 6',
                'Grade 7','Grade 8','Grade 9','Grade 10','Grade 11','Grade 12'
            ];
            $months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];

            // 4️⃣ Initialize empty data
            $data = [];
            foreach ($grades as $grade) {
                $data[$grade] = array_fill_keys($months, 0);
                $data[$grade]['Total'] = 0;
            }

            // 5️⃣ Process circulation records
            foreach ($circulations as $record) {
                $patronId = $record->patron_id;
                $status = $record->status ?? null;

                // Only count if patron exists in users
                $grade = $users[$patronId] ?? null;
                if (!$grade || !isset($data[$grade])) continue;

                // Parse loan_date correctly for MongoDB $date
                $loanDateRaw = $record->loan_date;
                $loanDate = null;

                if (is_array($loanDateRaw) && isset($loanDateRaw['$date'])) {
                    $loanDate = Carbon::parse($loanDateRaw['$date']);
                } elseif ($loanDateRaw) {
                    $loanDate = Carbon::parse($loanDateRaw);
                }

                if (!$loanDate) continue;

                // Map month
                $month = $months[(int)$loanDate->format('n') - 1];

                // Increment count
                $data[$grade][$month] += 1;
                $data[$grade]['Total'] += 1;
            }

            // 6️⃣ Calculate Grade School and High School totals
            $gradeSchoolGrades = array_slice($grades, 0, 6);
            $highSchoolGrades = array_slice($grades, 6, 6);

            $gradeSchoolTotals = array_fill_keys($months, 0);
            $gradeSchoolTotals['Total'] = 0;
            foreach ($gradeSchoolGrades as $grade) {
                foreach ($months as $month) {
                    $gradeSchoolTotals[$month] += $data[$grade][$month];
                }
                $gradeSchoolTotals['Total'] += $data[$grade]['Total'];
            }

            $highSchoolTotals = array_fill_keys($months, 0);
            $highSchoolTotals['Total'] = 0;
            foreach ($highSchoolGrades as $grade) {
                foreach ($months as $month) {
                    $highSchoolTotals[$month] += $data[$grade][$month];
                }
                $highSchoolTotals['Total'] += $data[$grade]['Total'];
            }

            // 7️⃣ Calculate overall totals
            $overallTotals = array_fill_keys($months, 0);
            $overallTotals['Total'] = 0;
            foreach ($months as $month) {
                $overallTotals[$month] = $gradeSchoolTotals[$month] + $highSchoolTotals[$month];
            }
            $overallTotals['Total'] = $gradeSchoolTotals['Total'] + $highSchoolTotals['Total'];

            // 8️⃣ Return JSON for JS
            return response()->json([
                'data' => $data,
                'gradeSchoolTotals' => $gradeSchoolTotals,
                'highSchoolTotals' => $highSchoolTotals,
                'overallTotals' => $overallTotals
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }


    //college
      public function getCollegeUtilization()
    {
        try {
            // 1️⃣ Load all circulation records
            $circulations = CirculationModel::all();

            // 2️⃣ Map patron_id => course
            $users = User::pluck('course', 'patron_id')->toArray();

            // 3️⃣ Define college courses (adjust based on your app)
            $courses = [
                'BS Information Technology',
                'BS Computer Science',
                'BS Business Administration',
                'BS Education',
                'BS Nursing',
                'BS Engineering',
                'BS Architecture'
            ];

            $months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];

            // 4️⃣ Initialize empty data
            $data = [];
            foreach ($courses as $course) {
                $data[$course] = array_fill_keys($months, 0);
                $data[$course]['Total'] = 0;
            }

            // 5️⃣ Process circulation records
            foreach ($circulations as $record) {
                $patronId = $record->patron_id;
                $status = $record->status ?? null;

                $course = $users[$patronId] ?? null;
                if (!$course || !isset($data[$course])) continue;

                // Parse loan_date
                $loanDateRaw = $record->loan_date;
                $loanDate = null;

                if (is_array($loanDateRaw) && isset($loanDateRaw['$date'])) {
                    $loanDate = Carbon::parse($loanDateRaw['$date']);
                } elseif ($loanDateRaw) {
                    $loanDate = Carbon::parse($loanDateRaw);
                }

                if (!$loanDate) continue;

                $month = $months[(int)$loanDate->format('n') - 1];

                // Increment count
                $data[$course][$month] += 1;
                $data[$course]['Total'] += 1;
            }

            // 6️⃣ Calculate monthly totals across all courses
            $monthlyTotals = array_fill_keys($months, 0);
            $monthlyTotals['Total'] = 0;

            foreach ($courses as $course) {
                foreach ($months as $month) {
                    $monthlyTotals[$month] += $data[$course][$month];
                }
                $monthlyTotals['Total'] += $data[$course]['Total'];
            }

            // 7️⃣ Return JSON for JS
            return response()->json([
                'data' => $data,
                'monthlyTotals' => $monthlyTotals
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
