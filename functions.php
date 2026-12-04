<?php

function formatDuration($weeks)
{
    $weeks = (int) $weeks;

    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

function getCourseSummaries($courses)
{
    return array_map(
        fn($course) => $course["title"] . " (" . $course["Length"] . ")",
        $courses
    );
}

function getTotalWeeks($courses)
{
    return array_reduce(
        $courses,
        fn($total, $course) => $total + (int) $course["Length"],
        0
    );
}