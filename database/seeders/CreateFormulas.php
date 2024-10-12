<?php

namespace Database\Seeders;

use App\Models\Formula;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CreateFormulas extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $sql = "
        INSERT INTO `formulas` (`id`, `cycle_id`, `formula_name`, `formula_description`, `formula`, `created_by`, `created_at`, `updated_at`, `is_system`) VALUES
	(1, 9, 'Get Program Name', 'student accounts Column H-- Please omit \"independent study -\"', '{remove:\"Independent Study - \"}:[~999|2~]{Student Accounts-&gt; Column_H -&gt; (Enrollments1) Program}', 1, '2024-10-02 12:10:54', '2024-10-04 15:08:41', 1),
	(2, 9, 'Teacher Name', 'Get Teacher name', '[~999|1~]{Teacher Student-&gt; Column_A -&gt; (Staff1) First Name}{+}[~999|1~]{Teacher Student-&gt; Column_B -&gt; (Staff1) Last Name}', 1, '2024-10-02 12:21:22', '2024-10-04 15:09:52', 1),
	(3, 9, 'Get CAASPP Math', 'Get CAASPP column 01', '{getCaasppMath01}:[~999|18~]{CAASPP-&gt; Column_A -&gt; RecordType}:[~999|18~]{CAASPP-&gt; Column_EV -&gt; AchievementLevels}', 1, '2024-10-03 20:54:41', '2024-10-04 17:43:44', 1),
	(4, 9, 'Get CAASPP Reading', 'Get CAASPP column 02', '{getCaasppMath01}:[~999|18~]{CAASPP-&gt; Column_A -&gt; RecordType}:[~999|18~]{CAASPP-&gt; Column_EV -&gt; AchievementLevels}', 1, '2024-10-03 20:55:35', '2024-10-04 17:43:56', 1),
	(5, 9, 'Teacher Id', 'get the value of teacher id from the main source (studen accounts,math_list)', '{self:teacher_id}', 1, '2024-10-04 13:03:00', '2024-10-04 13:03:00', 1),
	(6, 9, 'Student Id', 'get the value of student id from the main source (studen accounts,math_list)', '{self:student_id}', 1, '2024-10-04 13:03:28', '2024-10-04 13:03:28', 1),
	(7, 9, 'Cycle Id', 'get the value of cycle id from the main source (studen accounts,math_list)', '{self:cycle_id}', 1, '2024-10-04 15:41:33', '2024-10-04 15:41:33', 0),
	(8, 9, 'Get iReady Math BOY Growth Equivalence', 'Get iReady Math BOY Growth Equivalence', '{getEquivalences}:[~999|5~]{iReady Math BOY-&gt; Column_AF -&gt; Overall Placement}', 1, '2024-10-04 19:15:12', '2024-10-05 10:15:06', 1),
	(9, 9, 'Get iReady Reading BOY Growth Equivalence', 'Get iReady Reading BOY Growth Equivalence', '{getEquivalences}:[~999|6~]{iReady Reading BOY-&gt; Column_AF -&gt; Overall Placement}', 1, '2024-10-04 19:16:14', '2024-10-04 19:16:14', 1),
	(45, 9, 'Substract column S-M', 'Substract column S-M', '[~999|999~]{Consolidated -&gt; column_S -&gt; iReady Math Points Fall}{-}[~999|999~]{Consolidated -&gt; column_M -&gt; ELA Intervention Recommendation}', 1, '2024-10-04 20:13:40', '2024-10-04 20:13:40', 0),
	(10, 9, 'Get easyCBM Fall Growth Equivalence', 'Get easyCBM Fall Growth Equivalence', '{getEquivalences}:{place column name to evaluate}', 1, '2024-10-04 19:16:14', '2024-10-05 10:25:24', 1),
	(11, 9, 'Get iReady Math Mid Year Growth Equivalence', 'Get iReady Math Mid Year Growth Equivalence', '{getEquivalences}:{place column name to evaluate}', 1, '2024-10-04 19:16:14', '2024-10-05 10:25:35', 1),
	(12, 9, 'Get iReady Reading Mid Year Growth Equivalence', 'Get iReady Reading Mid Year Growth Equivalence', '{getEquivalences}:{place column name to evaluate}', 1, '2024-10-04 19:16:14', '2024-10-05 10:25:52', 1),
	(13, 9, 'Get iReady Math EOY Growth Equivalence', 'Get iReady Math EOY Growth Equivalence', '{getEquivalences}:{place column name to evaluate}', 1, '2024-10-04 19:16:14', '2024-10-05 10:26:05', 1),
	(14, 9, 'Get iReady Reading EOY Growth Equivalence', 'Get iReady Reading EOY Growth Equivalence', '{getEquivalences}:{place column name to evaluate}', 1, '2024-10-04 19:16:14', '2024-10-05 10:26:15', 1);

        ";
        Formula::truncate();
    $result = \DB::statement($sql);
    }
}
