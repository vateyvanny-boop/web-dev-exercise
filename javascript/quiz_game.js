document.addEventListener ("DOMContentLoaded", function(){
	const question = document.getElementById ("question");
	const choices = document.getElementById ("choices");
	const nextBtn =  document.getElementById ("nextBtn");
	const quizData = [
		{
			question: "តើប្រទេសណាដែលសម្បូរប្រាសាទ?",
			choices: ["ជប៉ុន", "វៀតណាម", "កម្ពុជា", "ឡាវ"],
			answer:"កម្ពុជា"
		},
		{
			question: "តើផ្កាអ្វីដែលគេយកទៅថ្វាយព្រះ?",
			choices: ["ផ្កាឈូក", "ផ្ការំដួល" , "ផ្កាចំប៉ា" ,"ផ្កាកុលាប"],
			answer:"ផ្កាឈូក"
		},
		{
			question: "តើសមុទ្រប្រទេសណាដែលស្អាតជាងគេ?",
			choices: ["កម្ពុជា", "ហ្វីលីពីន", "ម៉ាល់ឌីវ", "ឧណ្ឌូនេស៊ី"],
			answer:"ម៉ាល់ឌីវ"
		},
		{
			question:"តើអ្នកចូលចិត្តម្ហូបអ្វី?",
			choices: ["គុយទាវ", "ឆាជូរអែម", "សម្លម្ជូរគ្រឿង", "មាន់ដុត"],
			answer:"គុយទាវ"
		},
		{
			question: "តើអ្នកចូលចិត្តទៅដើរលេងនៅខេត្តណា?",
			choices: ["តាកែវ", "កំពត", "សៀមរាប", "កោះកុង"],
			answer: "កំពត"
		}

	];
	const result = document.getElementById("result");

	let currentQuiz = 0;
	let score = 0;
	let grow = true;
	let scale = 1;

	function loadQuiz() {
		nextBtn.classList.add("hidden");
		const currentDate = quizData[currentQuiz];
		question.textContent = currentDate.question;

		choices.innerHTML = "";
		const choicesArr = currentDate.choices;
		choicesArr.forEach(choice => {
			const button = document.createElement("button");
			button.textContent = choice;
			button.addEventListener("click", selectAnswer);
			choices.appendChild(button);
		});		
	}

	function selectAnswer(e) {
		const selectAnswer = e.target.textContent;
		const correctAnswer = quizData[currentQuiz].answer;

		if (selectAnswer === correctAnswer) {
			e.target.style.backgroundColor = "lightgreen";
			score++;

		} else {
			e.target.style.backgroundColor = "salmon";
		}

		nextBtn.classList.remove("hidden");
		Array.from(choices.children).forEach(btn => btn.disabled = true);
	}
	function animate() {
		if (grow) {
			scale += 0.01;
			if (scale > 1.5) grow = false; 

		} else {
			scale -=0.01;
			if (scale < 1) grow = true;
		}
		result.style.transform = `scale(${scale})`;
		requestAnimationFrame(animate);

	}
	function showResult() {
		document.getElementById("quiz").classList.add("hidden");
		result.classList.remove("hidden");
		result.textContent = `ពិន្ទុរបស់អ្នកគឺ ${score} / ${quizData.length}`;
		animate();
	}

	nextBtn.addEventListener("click" , function(event) {
		currentQuiz++;
		if(currentQuiz < quizData.length) {
			loadQuiz();

		} else {
			showResult();
		}
		

	});

	loadQuiz();
});