<?php
$featuredCourses = [
    [
        "title" => "Full Stack Development",
        "description" => "Learn HTML, CSS, JavaScript, PHP and MySQL.",
        "image" => "images/fullstack.jpg",
        "alt" => "Full Stack Development",
        "category" => [
            "Type" => "Programming Course",
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ],
        "link" => "https://www.w3schools.com/html/"
    ],
    [
        "title" => "Software Development",
        "description" => "Learn software development using Java.",
        "image" => "images/oop.jpg",
        "alt" => "Software Development",
        "category" => [
            "Type" => "Programming Course",
            "Level" => "Intermediate",
            "Length" => "8 weeks"
        ],
        "link" => "https://www.w3schools.com/java/"
    ],
    [
        "title" => "Machine Learning",
        "description" => "Learn basic concepts of AI and Machine Learning.",
        "image" => "images/ai.jpg",
        "alt" => "Artificial Intelligence",
        "category" => [
            "Type" => "Machine Learning Course",
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ],
        "link" => "https://www.w3schools.com/ai/"
    ]
];

// 4.1 Format Course Duration
function formatDuration($weeks) {
    if ($weeks == 1) {
        return "1 week";
    } else {
        return $weeks . " weeks";
    }
}

// 4.2 Get Courses By Level
function getCoursesByLevel($courses, $level) {
    return array_filter($courses, function($course) use ($level) {
        return $course["category"]["Level"] == $level;
    });
}

// 4.3 Get Course Summaries
function getCourseSummaries($courses) {
    return array_map(function($course) {
        return $course["title"] . " (" . $course["category"]["Length"] . ")";
    }, $courses);
}

// 4.4 Get Total Study Weeks
function getTotalWeeks($courses) {
    return array_reduce($courses, function($total, $course) {
        return $total + (int) $course["category"]["Length"];
    }, 0);
}