<?php

namespace App\Enums;

/** The four types of experience. The values match the frontend's `data/experienceOptions.js`. */
enum ExperienceType: string
{
    case Job = 'job';
    case Freelance = 'freelance';
    case Internship = 'internship';
    case Projects = 'projects';
}
