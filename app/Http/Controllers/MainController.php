<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class MainController extends Controller
{
    private $app_data = [];

    public function __construct() {
        // load app_data.php file from app folder
        $this->app_data = require(app_path('app_data.php'));
    }

    public function startGame(): View {
        return view('home');
    }

    public function prepareGame(Request $request): void {
        // validate request
        $request->validate([
            'total_questions' => 'required|integer|min:3|max:30',
        ],
        [
            'total_questions.required' => 'O numero de perguntas é obrigatório.',
            'total_questions.integer' => 'O numero de perguntas deve ser um numero inteiro.',
            'total_questions.min' => 'O numero de perguntas deve ser no minimo 3.',
            'total_questions.max' => 'O numero de perguntas deve ser no maximo 30.',
        ]
        );

        // get total questions from request
        $total_questions = intval($request->input('total_questions'));

        // prepare all the quiz structure
        $quiz = $this->prepareQuiz($total_questions);

        dd($quiz);
    }

    private function prepareQuiz($total_questions) {
        // prepare the quiz structure
        echo 'ok';
    }
}
