 <x-main-layout pageTitle='Quiz Game'>

 <div class="container">

        <x-question :country="$country" :currentQuestion="$currentQuestion" :totalQuestions="$totalQuestions" />

        <div class="row">

            @foreach ($answers as $answer)

                <x-answer :capital="$answer" />

            @endforeach

        </div>


    </div>

<x-cancel />

 </x-main-layout>
