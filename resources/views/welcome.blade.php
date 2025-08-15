@extends('app')

@section('body')

    <div class="conteiner-fluid">
        <div class="row justify-content-center">
            <div class="col-3 d-flex align-content-center flex-wrap">
                <div class="row">
                    <img src="{{ asset('imgs/dupla2024.jpg') }}" alt="E somos dupla até hoje">
                </div>
            </div>
            <div class="col-6">
                <div class="card">
                    <div class="card-body">
                        <h1 class="text-center">Bem vindo ao RECIVERY!</h1>
                        <h4>O que é o RECIVERY?</h4>
                        <p>O RECIVERY é uma plataforma desenvolvida para facilitar o acesso a pontos de coleta de materiais 
                            recicláveis na região do Alto Vale do Itajaí. Nosso objetivo é conectar pessoas que desejam descartar
                            resíduos de maneira correta com coletores e recicladores, promovendo a sustentabilidade e a preservação
                            do meio ambiente.</p>
            
                        <h4>Como o projeto começou?</h4>
                        <p>A ideia do RECIVERY surgiu da necessidade de melhorar a comunicação entre a população e os profissionais
                            da reciclagem. Durante nossa pesquisa, percebemos que muitas pessoas enfrentam dificuldades em encontrar
                            locais adequados para descartar seus materiais recicláveis. Além disso, a falta de informações acessíveis
                            contribui para o descarte incorreto de resíduos, prejudicando o meio ambiente.</p>
                        <p>Para enfrentar esse desafio, decidimos criar uma solução tecnológica que pudesse facilitar a identificação
                            de pontos de coleta na região. O desenvolvimento do RECIVERY envolveu pesquisas detalhadas, entrevistas
                            com especialistas em reciclagem e a criação de protótipos que foram validados por profissionais do setor.</p>
            
                        <h4>O que você encontra aqui?</h4>
                        <p>No RECIVERY, você pode facilmente localizar pontos de coleta próximos a você, entender como descartar
                             corretamente diferentes tipos de resíduos e contribuir para um futuro mais sustentável. A integração
                              com uma API de geolocalização gratuita garante que você tenha acesso a mapas atualizados e precisos,
                               facilitando a sua jornada na reciclagem.</p>
            
                        <h4>Nosso compromisso</h4>
                        <p>Nosso compromisso é com o meio ambiente e com a comunidade. Estamos constantemente aprimorando nossa
                             plataforma para oferecer a melhor experiência possível, tornando a reciclagem mais acessível para todos.
                              Acreditamos que, juntos, podemos fazer a diferença e criar um mundo mais limpo e sustentável.</p>
                    </div>
                </div>
            </div>
            <div class="col-3 d-flex align-content-center flex-wrap">
                <div class="row">
                    <img src="{{ asset('imgs/fotocMatheus.jpeg') }}" alt="Fizemos parceria com coletores da região">
                </div>
            </div>
        </div>
    </div>

@endsection 