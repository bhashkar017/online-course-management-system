<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Department;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Assignment;
use App\Models\Enrollment;
use App\Models\Submission;
use App\Models\Discussion;
use App\Models\LessonProgress;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Users
        $admin = User::create([
            'name' => 'University Administrator',
            'email' => 'admin@university.edu',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $profGrace = User::create([
            'name' => 'Dr. Grace Hopper',
            'email' => 'grace@university.edu',
            'password' => Hash::make('password'),
            'role' => 'professor',
        ]);

        $profAlan = User::create([
            'name' => 'Dr. Alan Turing',
            'email' => 'alan@university.edu',
            'password' => Hash::make('password'),
            'role' => 'professor',
        ]);

        $studentAda = User::create([
            'name' => 'Ada Lovelace',
            'email' => 'ada@university.edu',
            'password' => Hash::make('password'),
            'role' => 'student',
        ]);

        $studentLinus = User::create([
            'name' => 'Linus Torvalds',
            'email' => 'linus@university.edu',
            'password' => Hash::make('password'),
            'role' => 'student',
        ]);

        $studentMargaret = User::create([
            'name' => 'Margaret Hamilton',
            'email' => 'margaret@university.edu',
            'password' => Hash::make('password'),
            'role' => 'student',
        ]);

        // 2. Create Departments
        $csDept = Department::create([
            'name' => 'Computer Science & Engineering',
            'code' => 'CS',
        ]);

        $eeDept = Department::create([
            'name' => 'Electrical Engineering',
            'code' => 'EE',
        ]);

        // 3. Create Courses
        $cs101 = Course::create([
            'title' => 'Introduction to Computer Science',
            'code' => 'CS101',
            'description' => 'An introduction to the fundamental concepts of computer science. Topics include computer organization, representation of data, software development concepts, algorithms, and a broad view of advanced computing applications.',
            'department_id' => $csDept->id,
            'professor_id' => $profGrace->id,
            'price' => 0,
        ]);

        $cs202 = Course::create([
            'title' => 'Algorithms and Data Structures',
            'code' => 'CS202',
            'description' => 'A rigorous introduction to advanced data structures (heaps, trees, hash tables) and standard algorithm design paradigms, including sorting, searching, recursion, and basic graph algorithms.',
            'department_id' => $csDept->id,
            'professor_id' => $profAlan->id,
            'price' => 149,
        ]);

        // 4. Create Lessons
        $lesson1 = Lesson::create([
            'course_id' => $cs101->id,
            'title' => 'Welcome to CS101 & Binary Representation',
            'content' => "# Welcome to CS101!\n\nIn this lecture, we introduce the concept of modern computing and computer systems. We explore how information is represented digitally using bits and bytes.\n\n### Core Topics\n- Introduction to digital logic\n- Decimal vs. Binary systems\n- Converting binary to decimal and vice versa\n- Hexadecimal notation and ASCII systems",
            'order' => 1,
        ]);

        $lesson2 = Lesson::create([
            'course_id' => $cs101->id,
            'title' => 'Introduction to PHP & The Web',
            'content' => "# Introduction to PHP & The Web\n\nPHP is a highly versatile, server-side scripting language designed specifically for web development. Today, we will learn how PHP processes HTTP requests and renders dynamic HTML.\n\n### Core Topics\n- Client-Server Architecture\n- Declaring variables and functions in PHP\n- Form handling with GET and POST requests\n- Setting up a local PHP environment",
            'order' => 2,
        ]);

        $lesson3 = Lesson::create([
            'course_id' => $cs101->id,
            'title' => 'Object-Oriented Programming (OOP) Principles',
            'content' => "# Object-Oriented Programming\n\nOOP is a programming paradigm based on the concept of 'objects', which can contain data (attributes) and code (methods). OOP provides structured, modular, and reusable code paradigms.\n\n### Four Pillars of OOP\n1. **Encapsulation**: Hiding state and exposing controlled methods.\n2. **Abstraction**: Hiding internal implementation and showing simplified interfaces.\n3. **Inheritance**: Creating hierarchical relationships between classes (Parent-Child).\n4. **Polymorphism**: Implementing unique behaviors for shared method signatures.",
            'order' => 3,
        ]);

        $cs202_lesson1 = Lesson::create([
            'course_id' => $cs202->id,
            'title' => 'Complexity Analysis & Big O Notation',
            'content' => "# Algorithm Complexity\n\nUnderstanding how algorithms scale is crucial for software engineering. Today, we explore asymptotic analysis and how we mathematically represent execution time (Time Complexity) and memory usage (Space Complexity).\n\n### Key Concepts\n- Constant time: O(1)\n- Logarithmic time: O(log n)\n- Linear time: O(n)\n- Quadratic time: O(n^2)",
            'order' => 1,
        ]);

        $cs202_lesson2 = Lesson::create([
            'course_id' => $cs202->id,
            'title' => 'Efficient Sorting Paradigms',
            'content' => "# Sorting Algorithms\n\nSorting is one of the most studied problems in computer science. Today we compare elementary sorting algorithms with advanced Divide-and-Conquer sorting algorithms.\n\n### Comparative Overview\n- **Selection Sort / Bubble Sort**: O(n^2)\n- **Merge Sort**: O(n log n) stable, requires helper space\n- **Quick Sort**: O(n log n) average case, in-place",
            'order' => 2,
        ]);

        // 5. Create Assignments
        $assign1 = Assignment::create([
            'course_id' => $cs101->id,
            'title' => 'Binary Conversion & Logic Practice',
            'description' => "Complete the conversion practice sheet. Write out the binary representation of: 42, 127, and 255. Additionally, write a short explanation of the difference between unsigned and signed integers in Two's Complement.",
            'due_date' => Carbon::now()->addDays(5),
            'points' => 100,
        ]);

        $assign2 = Assignment::create([
            'course_id' => $cs101->id,
            'title' => 'Building a Simple OOP Calculator in PHP',
            'description' => "Create a PHP class `Calculator` that implements basic mathematical methods: `add()`, `subtract()`, `multiply()`, `divide()`, and `power()`. Include error handling for division by zero using Exceptions. Upload your .php file.",
            'due_date' => Carbon::now()->addDays(12),
            'points' => 100,
        ]);

        $cs202_assign1 = Assignment::create([
            'course_id' => $cs202->id,
            'title' => 'Implementing Merge Sort and Measuring Complexity',
            'description' => "Implement Merge Sort in the programming language of your choice. Create a test script that measures the time taken to sort arrays of sizes 1,000, 10,000, and 100,000. Submit a short PDF report detailing your findings and a graph.",
            'due_date' => Carbon::now()->addDays(7),
            'points' => 150,
        ]);

        // 6. Create Enrollments
        Enrollment::create(['user_id' => $studentAda->id, 'course_id' => $cs101->id]);
        Enrollment::create(['user_id' => $studentAda->id, 'course_id' => $cs202->id]);

        Enrollment::create(['user_id' => $studentLinus->id, 'course_id' => $cs101->id]);

        Enrollment::create(['user_id' => $studentMargaret->id, 'course_id' => $cs202->id]);

        // 7. Create Submissions (graded & ungraded)
        // Linus Torvalds CS101 Assignment 1 (Graded)
        Submission::create([
            'assignment_id' => $assign1->id,
            'user_id' => $studentLinus->id,
            'content' => "Unsigned representation is simple but cannot hold negatives. Two's Complement represents negatives by flipping bits and adding 1. 42 is 00101010, 127 is 01111111, 255 is 11111111.",
            'grade' => 95,
            'feedback' => "Excellent work Linus! The conversions are 100% correct, and your explanation of Two's Complement is brief but highly accurate.",
            'submitted_at' => Carbon::now()->subDays(2),
        ]);

        // Ada Lovelace CS101 Assignment 1 (Ungraded)
        Submission::create([
            'assignment_id' => $assign1->id,
            'user_id' => $studentAda->id,
            'content' => "Conversion Results:\n42 = 00101010 in binary\n127 = 01111111 in binary\n255 = 11111111 in binary\n\nDifference description: Unsigned representation only covers non-negative numbers, doubling the positive range. Signed representation allocates the most significant bit (MSB) as the sign bit, allowing representing negatives.",
            'submitted_at' => Carbon::now()->subHours(5),
        ]);

        // 8. Create Lesson Progress (Some lessons already completed!)
        LessonProgress::create([
            'user_id' => $studentAda->id,
            'lesson_id' => $lesson1->id,
            'completed_at' => Carbon::now()->subDays(1),
        ]);
        LessonProgress::create([
            'user_id' => $studentLinus->id,
            'lesson_id' => $lesson1->id,
            'completed_at' => Carbon::now()->subDays(2),
        ]);

        // 9. Create Course Discussions
        $disc1 = Discussion::create([
            'course_id' => $cs101->id,
            'user_id' => $studentAda->id,
            'message' => "Hello everyone! Can someone clarify how we represent negative numbers? What is the core reason Two's Complement is preferred over Sign-Magnitude representation?",
        ]);

        $disc2 = Discussion::create([
            'course_id' => $cs101->id,
            'user_id' => $profGrace->id,
            'message' => "Excellent question, Ada! Two's Complement is preferred because it avoids the issue of a 'negative zero' (-0) which occurs in Sign-Magnitude. Additionally, in Two's Complement, the hardware adder circuitry does not need to handle subtraction differently; subtraction is simply adding a negative number!",
            'parent_id' => $disc1->id,
        ]);

        $disc3 = Discussion::create([
            'course_id' => $cs101->id,
            'user_id' => $studentLinus->id,
            'message' => "Yes, this makes ALU design significantly simpler! It's beautiful how the logic gates simplify standard binary arithmetic.",
            'parent_id' => $disc1->id,
        ]);
    }
}
