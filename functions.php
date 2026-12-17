
<?php

// FUNCTION 1: FORMAT DURATION
function formatDuration($weeks) {

    return $weeks === 1 ? "1 week" : $weeks . " weeks";

}


// FUNCTION 2: GET COURSES BY LEVEL
function getCoursesByLevel($courses, $level) {

    return array_filter(
        $courses,
        fn($course) => $course["category"]["Level"] === $level
    );

}


// FUNCTION 3: GET COURSE SUMMARIES
function getCourseSummaries($courses) {

    return array_map(
        fn($course) => $course["title"] . " (" . $course["category"]["Length"] . ")",
        $courses
    );

}


// FUNCTION 4: GET TOTAL WEEKS
function getTotalWeeks($courses) {

    return array_reduce(
        $courses,
        fn($total, $course) => $total + (int) $course["category"]["Length"],
        0
    );

}

?>
