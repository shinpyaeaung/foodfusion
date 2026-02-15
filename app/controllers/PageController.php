<?php
class PageController
{
    public function resources(): array
    {
        return [
            'culinary' => [
                ['title' => 'Knife Skills 101', 'file' => 'knife-skills.pdf'],
                ['title' => 'Sauce Masterclass', 'file' => 'sauce-masterclass.pdf'],
                ['title' => 'Pantry Staples Checklist', 'file' => 'pantry-staples.pdf'],
            ],
            'educational' => [
                ['title' => 'Sustainable Kitchen Tips', 'file' => 'sustainable-kitchen.pdf'],
                ['title' => 'Reducing Food Waste', 'file' => 'food-waste.pdf'],
                ['title' => 'Energy Efficient Cooking', 'file' => 'energy-efficient-cooking.pdf'],
            ],
        ];
    }

    public function events(): array
    {
        return [
            ['title' => 'Mediterranean Magic Workshop', 'date' => 'May 28', 'location' => 'Online'],
            ['title' => 'Plant-Based Picnic', 'date' => 'June 5', 'location' => 'London'],
            ['title' => 'Spice Tour of India', 'date' => 'June 18', 'location' => 'Online'],
        ];
    }

    public function newsFeed(): array
    {
        return [
            ['title' => 'Spring Produce Spotlight: Asparagus', 'snippet' => 'Learn how to roast, grill, and sauté seasonal asparagus like a pro.'],
            ['title' => '5-Minute Sauces to Elevate Any Meal', 'snippet' => 'From chimichurri to tahini drizzle, these sauces make weeknight dinners shine.'],
            ['title' => 'Community Challenge: Zero-Waste Cooking', 'snippet' => 'Share your best leftovers remix for a chance to be featured.'],
        ];
    }
}
