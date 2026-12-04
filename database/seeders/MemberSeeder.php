<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        // [name, email, phone, joined_at]
        $rows = [
            ['Sok Dara', 'dara.sok@student.rupp.edu.kh', '012 345 678', '2026-09-15'],
            ['Chan Sophea', 'sophea.chan@student.rupp.edu.kh', '097 221 908', '2026-09-15'],
            ['Kim Lida', null, '088 765 432', '2026-10-02'],
            ['Heng Rithy', 'rithy.heng@student.rupp.edu.kh', null, '2026-10-10'],
            ['Ly Bopha', 'bopha.ly@student.rupp.edu.kh', '016 554 320', '2026-10-21'],
            ['Meas Sokha', 'sokha.meas@student.rupp.edu.kh', '011 223 344', '2026-10-22'],
            ['Pich Vanna', 'vanna.pich@student.rupp.edu.kh', '012 998 877', '2026-10-25'],
            ['Chea Sreyneang', 'sreyneang.chea@student.rupp.edu.kh', '093 456 789', '2026-10-28'],
            ['Yim Sovann', 'sovann.yim@student.rupp.edu.kh', null, '2026-11-01'],
            ['Tep Chantha', 'chantha.tep@student.rupp.edu.kh', '017 665 432', '2026-11-02'],
            ['Seng Piseth', 'piseth.seng@student.rupp.edu.kh', '098 112 233', '2026-11-03'],
            ['Orn Sreypov', 'sreypov.orn@student.rupp.edu.kh', '085 334 556', '2026-11-04'],
            ['Chhun Vibol', 'vibol.chhun@student.rupp.edu.kh', '010 778 899', '2026-11-05'],
            ['Nget Malis', 'malis.nget@student.rupp.edu.kh', null, '2026-11-06'],
            ['Run Samnang', 'samnang.run@student.rupp.edu.kh', '096 223 311', '2026-11-07'],
            ['Khun Dalin', 'dalin.khun@student.rupp.edu.kh', '012 556 677', '2026-11-08'],
            ['Sao Kosal', 'kosal.sao@student.rupp.edu.kh', '078 990 012', '2026-11-09'],
            ['Eng Channary', 'channary.eng@student.rupp.edu.kh', '069 887 665', '2026-11-10'],
            ['Lim Visal', 'visal.lim@student.rupp.edu.kh', '015 443 221', '2026-11-11'],
            ['Neang Sreymom', 'sreymom.neang@student.rupp.edu.kh', '092 665 544', '2026-11-12'],
        ];

        foreach ($rows as [$name, $email, $phone, $joined]) {
            Member::updateOrCreate(
                ['name' => $name],
                ['email' => $email, 'phone' => $phone, 'joined_at' => $joined]
            );
        }
    }
}
