<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        // [isbn, title, author, category, year, total, available, shelf]
        $rows = [
            ['978-0-13-468599-1', 'Clean Code', 'Robert C. Martin', 'Computer Science', 2008, 4, 3, 'A-01'],
            ['978-1-4919-1889-0', 'Learning PHP, MySQL & JavaScript', 'Robin Nixon', 'Computer Science', 2021, 3, 2, 'A-02'],
            ['978-0-262-03384-8', 'Introduction to Algorithms', 'Thomas H. Cormen', 'Computer Science', 2009, 2, 0, 'A-03'],
            ['978-0-07-338309-4', 'Engineering Mechanics', 'Russell C. Hibbeler', 'Engineering', 2016, 5, 4, 'B-01'],
            ['978-1-118-96059-2', 'Calculus: Early Transcendentals', 'James Stewart', 'Mathematics', 2015, 6, 5, 'C-01'],
            ['978-9-99-635712-4', 'Tum Teav', 'Preah Botumthera Som', 'Khmer Literature', 2005, 6, 6, 'D-01'],
            ['978-0-19-431251-3', 'Oxford Practice Grammar', 'John Eastwood', 'English', 2019, 3, 0, 'E-01'],
            ['978-0-13-235088-4', 'Clean Architecture', 'Robert C. Martin', 'Computer Science', 2017, 3, 2, 'A-04'],
            ['978-0-13-110362-7', 'The C Programming Language', 'Brian W. Kernighan', 'Computer Science', 1988, 2, 1, 'A-05'],
            ['978-0-13-468599-2', 'Design Patterns', 'Erich Gamma', 'Computer Science', 1994, 3, 3, 'A-06'],
            ['978-0-13-359162-0', 'Operating System Concepts', 'Abraham Silberschatz', 'Computer Science', 2018, 4, 2, 'A-07'],
            ['978-0-13-459032-6', 'Computer Networks', 'Andrew S. Tanenbaum', 'Computer Science', 2010, 3, 0, 'A-08'],
            ['978-0-13-394138-2', 'Database System Concepts', 'Abraham Silberschatz', 'Computer Science', 2019, 4, 4, 'A-09'],
            ['978-0-07-352293-0', 'Mechanics of Materials', 'Ferdinand P. Beer', 'Engineering', 2014, 3, 2, 'B-02'],
            ['978-0-13-359127-9', 'Fluid Mechanics', 'Frank M. White', 'Engineering', 2016, 2, 1, 'B-03'],
            ['978-0-07-339817-3', 'Thermodynamics: An Engineering Approach', 'Yunus A. Cengel', 'Engineering', 2015, 4, 3, 'B-04'],
            ['978-0-13-144233-4', 'Engineering Circuit Analysis', 'William H. Hayt', 'Engineering', 2012, 3, 0, 'B-05'],
            ['978-1-119-45645-4', 'Linear Algebra and Its Applications', 'David C. Lay', 'Mathematics', 2016, 4, 3, 'C-02'],
            ['978-0-13-468600-4', 'Discrete Mathematics', 'Kenneth H. Rosen', 'Mathematics', 2018, 5, 5, 'C-03'],
            ['978-1-285-74155-0', 'Probability and Statistics', 'Jay L. Devore', 'Mathematics', 2015, 3, 1, 'C-04'],
            ['978-9-99-635713-1', 'Kakey', 'Ly Yuk', 'Khmer Literature', 1998, 4, 2, 'D-02'],
            ['978-9-99-635714-8', 'Phka Srapoun', 'Nou Hach', 'Khmer Literature', 1947, 3, 3, 'D-03'],
            ['978-9-99-635715-5', 'Reamker', 'Anonymous', 'Khmer Literature', 1800, 2, 2, 'D-04'],
            ['978-9-99-635716-2', 'Sophat', 'Rim Kin', 'Khmer Literature', 1960, 3, 0, 'D-05'],
            ['978-0-19-431252-0', 'English Grammar in Use', 'Raymond Murphy', 'English', 2019, 6, 4, 'E-02'],
            ['978-0-19-402500-3', 'Oxford Advanced Learner\'s Dictionary', 'Albert S. Hornby', 'English', 2015, 4, 3, 'E-03'],
            ['978-1-107-62878-0', 'Cambridge Vocabulary in Use', 'Michael McCarthy', 'English', 2017, 3, 2, 'E-04'],
            ['978-0-19-454197-2', 'Academic Writing Skills', 'Peter Chin', 'English', 2012, 2, 1, 'E-05'],
            ['978-0-13-235089-1', 'Refactoring', 'Martin Fowler', 'Computer Science', 2018, 3, 2, 'A-10'],
            ['978-0-13-419044-0', 'Laravel: Up & Running', 'Matt Stauffer', 'Computer Science', 2019, 2, 2, 'A-11'],
        ];

        foreach ($rows as [$isbn, $title, $author, $category, $year, $total, $available, $shelf]) {
            Book::updateOrCreate(['isbn' => $isbn], [
                'title' => $title,
                'author' => $author,
                'category' => $category,
                'published_year' => $year,
                'copies_total' => $total,
                'copies_available' => $available,
                'shelf' => $shelf,
            ]);
        }
    }
}
