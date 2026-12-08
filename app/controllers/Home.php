<?php
declare(strict_types=1);

final class Home extends Controller
{
    public function index(): void
    {
        $studentModel = new Student();
        $this->render('home', [
            'pageTitle' => 'Dashboard',
            'statistics' => $studentModel->statistics(),
            'recentStudents' => $studentModel->recent(5),
        ]);
    }
}
