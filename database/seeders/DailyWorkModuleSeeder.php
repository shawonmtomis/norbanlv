<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DailyWork\Task;
use App\Models\DailyWork\DailyWork;
use App\Models\DailyWork\PerformanceReview;
use App\Models\User;
use App\Models\OrderMaster;
use Carbon\Carbon;

class DailyWorkModuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Seeding Daily Work Module data...');

        // Get some users and orders to work with
        $users = User::whereIn('role', ['User', 'Supervisor'])->take(5)->get();
        $orders = OrderMaster::take(10)->get();
        $supervisor = User::where('role', 'Supervisor')->first();

        if ($users->isEmpty() || $orders->isEmpty()) {
            $this->command->warn('Not enough users or orders found. Skipping Daily Work Module seeding.');
            return;
        }

        // Create sample tasks
        $this->createSampleTasks($orders, $users, $supervisor);

        // Create sample daily work entries
        $this->createSampleDailyWork($users, $orders);

        // Create sample performance reviews
        $this->createSamplePerformanceReviews($users, $supervisor);

        $this->command->info('Daily Work Module seeding completed!');
    }

    private function createSampleTasks($orders, $users, $supervisor)
    {
        $this->command->info('Creating sample tasks...');

        $taskTemplates = [
            'Design Review',
            'Pattern Making',
            'Sample Development',
            'Material Sourcing',
            'Quality Control',
            'Production Planning',
            'Cutting',
            'Sewing',
            'Finishing',
            'Packaging'
        ];

        foreach ($orders->take(5) as $order) {
            foreach (collect($taskTemplates)->random(rand(3, 6)) as $taskName) {
                Task::create([
                    'name' => $taskName . ' - ' . ($order->style_number_name ?? 'Order #' . $order->id),
                    'description' => "Complete {$taskName} for order {$order->id}",
                    'order_id' => $order->id,
                    'assigned_to' => $users->random()->id,
                    'status' => collect(['pending', 'in_progress', 'completed'])->random(),
                    'priority' => collect(['low', 'medium', 'high', 'urgent'])->random(),
                    'estimated_hours' => rand(5, 40),
                    'due_date' => Carbon::now()->addDays(rand(1, 30)),
                    'created_by' => $supervisor->id,
                    'updated_by' => $supervisor->id,
                ]);
            }
        }

        $this->command->info('Created ' . Task::count() . ' tasks.');
    }

    private function createSampleDailyWork($users, $orders)
    {
        $this->command->info('Creating sample daily work entries...');

        $tasks = Task::with('order')->get();

        foreach ($users->where('role', 'User') as $user) {
            // Create work entries for the last 30 days
            for ($i = 0; $i < 30; $i++) {
                $workDate = Carbon::now()->subDays($i);
                
                // Skip weekends
                if ($workDate->isWeekend()) {
                    continue;
                }

                // Random chance to have work on this day
                if (rand(1, 100) > 80) {
                    continue;
                }

                $order = $orders->random();
                $task = $tasks->where('order_id', $order->id)->first();

                $workDescriptions = [
                    'Completed pattern adjustments and fitting trials',
                    'Worked on material cutting and preparation',
                    'Quality control checks and measurements',
                    'Sample development and prototyping',
                    'Design refinements and corrections',
                    'Production planning and resource allocation',
                    'Client meeting and requirement gathering',
                    'Technical documentation and reporting'
                ];

                DailyWork::create([
                    'user_id' => $user->id,
                    'work_date' => $workDate->toDateString(),
                    'order_id' => $order->id,
                    'task_id' => $task?->id,
                    'hours_worked' => rand(4, 8) + (rand(0, 1) * 0.5), // 4.0 to 8.5 hours
                    'work_description' => collect($workDescriptions)->random(),
                    'status' => collect(['pending', 'approved', 'rejected'])->random([70, 25, 5]), // 70% approved, 25% pending, 5% rejected
                    'approved_by' => rand(1, 100) > 30 ? User::where('role', '!=', 'User')->inRandomOrder()->first()?->id : null,
                    'approved_at' => rand(1, 100) > 30 ? $workDate->addDays(rand(1, 3)) : null,
                    'rejection_reason' => rand(1, 100) < 6 ? 'Insufficient detail in work description' : null,
                ]);
            }
        }

        $this->command->info('Created ' . DailyWork::count() . ' daily work entries.');
    }

    private function createSamplePerformanceReviews($users, $supervisor)
    {
        $this->command->info('Creating sample performance reviews...');

        if (!$supervisor) {
            $this->command->warn('No supervisor found. Skipping performance reviews.');
            return;
        }

        foreach ($users->where('role', 'User') as $user) {
            // Create monthly reviews for the last 3 months
            for ($i = 1; $i <= 3; $i++) {
                $reviewDate = Carbon::now()->subMonths($i)->endOfMonth();
                $periodFrom = $reviewDate->copy()->startOfMonth();
                $periodTo = $reviewDate->copy()->endOfMonth();

                $comments = [
                    'Excellent work quality and consistency. Meets all deadlines and requirements.',
                    'Good performance overall. Some improvement needed in time management.',
                    'Satisfactory work output. Regular attendance and punctuality maintained.',
                    'Outstanding dedication and quality. Exceeds expectations in most tasks.',
                    'Good team collaboration and technical skills. Consistent performance.',
                ];

                $recommendations = [
                    'Continue current performance level. Consider additional responsibilities.',
                    'Focus on improving communication and documentation skills.',
                    'Work on time management and priority setting.',
                    'Ready for more challenging tasks and leadership opportunities.',
                    'Maintain consistency and explore skill development opportunities.',
                ];

                PerformanceReview::create([
                    'user_id' => $user->id,
                    'reviewer_id' => $supervisor->id,
                    'review_type' => 'monthly',
                    'review_date' => $reviewDate,
                    'period_from' => $periodFrom,
                    'period_to' => $periodTo,
                    'performance_score' => rand(6, 10) + (rand(0, 9) * 0.1), // 6.0 to 10.0
                    'comments' => collect($comments)->random(),
                    'recommendations' => collect($recommendations)->random(),
                    'auto_generated' => rand(1, 100) > 70, // 30% auto-generated
                ]);
            }
        }

        $this->command->info('Created ' . PerformanceReview::count() . ' performance reviews.');
    }
}