<?php
// app/models/ResumeModel.php

class ResumeModel {
    
    // Fetch your main profile and summary based on your resume
    public function getProfile() {
        return [
            'name' => 'Heath Holuska', 
            'tagline' => 'IT Technician & Software Developer',
            'email' => 'Heath.Holuska@gmail.com', 
            'phone' => '(316) 821-6219',
            'summary' => 'Detail-oriented IT Technician with hands-on experience in hardware/software troubleshooting, system upgrades, and preventative maintenance. 8+ years of technical experience in a regulated environment at Pfizer. Currently pursuing a B.S. in Computer Science to expand technical expertise and strengthen programming, networking, and database knowledge.' 
        ];
    }

    // Fetch your work history based on your resume
    public function getExperience() {
        return [
            [
                'company' => 'Pfizer',
                'location' => 'McPherson, KS',
                'title' => 'Senior Production Operator II - Automated Visual Inspection',
                'dates' => 'May 2020 - February 2025',
                'description' => 'Operate, maintain, and oversee manufacturing equipment to produce sterile injectable medications. Diagnose and resolve equipment issues, conducting repairs as needed, ensuring equipment operates at peak performance. Lead and mentor shift personnel.' 
            ],
            [
                'company' => 'Pfizer',
                'location' => 'McPherson, KS',
                'title' => 'Pharmaceutical Assistant (Visual Inspection & AVI)',
                'dates' => 'August 2018 - May 2020',
                'description' => 'Examined pharmaceutical products for defects, contamination, and compliance with regulatory standards. Completed documentation for batch records in accordance with cGMP and regulatory requirements.'
            ],
            [
                'company' => 'Wal-Mart (Private Contractor)',
                'location' => 'Multiple Locations',
                'title' => 'IT Technician',
                'dates' => '2013',
                'description' => 'Responsible for updating POS and computer systems as needed for multiple locations. Hardware/software troubleshooting, system installation, upgrades, and end-user support.'
            ]
        ];
    }

    // Fetch your technical skills based on your resume
    public function getSkills() {
        return [
            'Programming & Software' => ['C++', 'C#', 'Java', 'Microsoft Office Suite', 'Database Familiarity'],
            'Systems & Networking' => ['Windows OS', 'POS systems', 'System Setup', 'Basic Networking'],
            'IT Support & Maintenance' => ['Hardware/Software Troubleshooting', 'System Installation', 'Preventative Maintenance', 'Root Cause Analysis'],
            'Certifications' => ['CompTia A+', 'Microsoft Foundational C#'] 
        ];
    }

    // Fetch your coding projects (Mockups to highlight your CS studies)
    public function getProjects() {
        return [
            [
                'title' => 'Retail Point of Sale (POS) Mockup',
                'technologies' => ['C#', '.NET', 'SQL'],
                'description' => 'A desktop application inspired by my IT experience at Wal-Mart. Designed to handle mock transactions, calculate totals, and update a local database inventory in real-time.',
                'link' => '#' 
            ],
            [
                'title' => 'Inventory Management System',
                'technologies' => ['Java', 'MySQL'],
                'description' => 'A full-stack CRUD (Create, Read, Update, Delete) application built for a university project. Allows users to securely log in, add new products, and track stock levels.',
                'link' => '#'
            ],
            [
                'title' => 'Data Sorting Visualizer',
                'technologies' => ['C++'],
                'description' => 'A command-line program that implements and visualizes various sorting algorithms (QuickSort, MergeSort, BubbleSort) to analyze their time and space complexity.',
                'link' => '#'
            ]
        ];
    }
}
?>