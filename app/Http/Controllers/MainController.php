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

    public function prepareGame(Request $request) {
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

        // store the quiz in session
        session()->put([
            'quiz' => $quiz,
            'total_questions' => $total_questions,
            'current_question' => 0,
            'correct_answers' => 0,
            'wrong_answers' => 0,
        ]);

        return redirect()->route('game');

    }

    private function prepareQuiz($total_questions): Array {
        // prepare the quiz structure
        $questions = [];
        $total_countries = count($this->app_data);

        // create countries index for unique questions
        $indexes = range(0, $total_countries - 1);
        shuffle($indexes);
        $indexes = array_slice($indexes, 0, $total_questions);

        // create array of questions
        $question_number = 1;
        foreach($indexes as $index) {
            $question['question_number'] = $question_number++;
            $question['country'] = $this->app_data[$index]['country'];
            $question['correct_answer'] = $this->app_data[$index]['capital'];

            // others answers
            // array_column, permite extrair todos os dados de uma coluna especifica de um array multidimensional
            $other_capitals = array_column($this->app_data, 'capital');

            // remove the correct answer from the array of other capitals
            // array_diff, permite comparar dois arrays e retornar os valores que existem no primeiro array e nao existe no segundo array
            $other_capitals = array_diff($other_capitals, [$question['correct_answer']]);

            // shuffle the wrong answers
            shuffle($other_capitals);
            // array_slice ira buscar desde o indice 0 do array criado e retirar apenas 3 elementos do array
            $question['wrong_answers'] = array_slice($other_capitals, 0, 3);

            // store answer result
            $question['correct'] = null;

            // store the questions in the questions array
            $questions[] = $question;
        }

        return $questions;
    }

    public function game(): View {
        $quiz = session('quiz');
        $total_questions = session('total_questions');
        $current_question = session('current_question') - 1;

        // prepare answers to show in view
        $answers = $quiz[$current_question]['wrong_answers'];
        $answers[] = $quiz[$current_question]['correct_answer'];

        // shuffle the answers
        shuffle($answers);

        return view('game')->with([
            'country' => $quiz[$current_question]['country'],
            'totalQuestions' => $total_questions,
            'currentQuestion' => $current_question,
            'answers' => $answers,
        ]);
    }

}
