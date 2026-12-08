<?php

namespace App\\Http\\Controllers;

use Inertia\\Inertia;
use Inertia\\Response;

class HomeController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('Home', [
            'services' => [
                ['number' => '01', 'title' => 'Digital strategy', 'description' => 'Clear direction and thoughtful planning to turn ambitious ideas into measurable progress.', 'icon' => 'compass'],
                ['number' => '02', 'title' => 'Product design', 'description' => 'Human-centered experiences that make complex products feel simple and intuitive.', 'icon' => 'layers'],
                ['number' => '03', 'title' => 'Development', 'description' => 'Reliable, scalable digital products built with modern technologies and care.', 'icon' => 'code'],
            ],
            'projects' => [
                ['category' => 'Brand experience', 'title' => 'Northstar identity', 'class' => 'project-one', 'number' => '01'],
                ['category' => 'Digital product', 'title' => 'Forma workspace', 'class' => 'project-two', 'number' => '02'],
                ['category' => 'E-commerce', 'title' => 'Atelier objects', 'class' => 'project-three', 'number' => '03'],
            ],
            'team' => [
                ['name' => 'Olivia Rhye', 'role' => 'Founder & Strategy', 'initials' => 'OR'],
                ['name' => 'Phoenix Baker', 'role' => 'Creative Director', 'initials' => 'PB'],
                ['name' => 'Lana Steiner', 'role' => 'Product Designer', 'initials' => 'LS'],
                ['name' => 'Demi Wilkinson', 'role' => 'Lead Developer', 'initials' => 'DW'],
            ],
            'posts' => [
                ['date' => 'May 16, 2025', 'category' => 'Insights', 'title' => 'Building a brand people remember', 'read' => '5 min read', 'class' => 'post-one'],
                ['date' => 'April 28, 2025', 'category' => 'Design', 'title' => 'The value of a considered digital experience', 'read' => '4 min read', 'class' => 'post-two'],
                ['date' => 'April 10, 2025', 'category' => 'Technology', 'title' => 'Making technology work for people', 'read' => '6 min read', 'class' => 'post-three'],
            ],
        ]);
    }
}
