<!DOCTYPE html>
<html>
    <link rel="stylesheet" href="style.css">
    <head>
        <title>Curriculum vitae</title>
        <meta charset="utf-8">
        <meta name="viewport"
           content="width=device-width, initial-scale=1, user-scalable=no">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
      </head>
      <body>
          <div class="cv-container">
            <div class="left-column">
             <div class="section">
                <h2>À PROPOS</h2>
                <p>
                  j’aime intégrer ou imaginer des interfaces modernes, les rendre responsive et les dynamiser avec des animations élégantes.
                </p>
                <p>
                  De nature débrouillard et indépendant dans mon travail, j’aime apprendre de nouvelles technologies, passer du temps à résoudre des problèmes et réaliser du code de qualité. Mes valeurs de travail : clean code, flexibilité, performance et sérieux.
                </p>
              </div>

              <div class="section">
                <h2>COMPÉTENCES</h2>
                <ul>
                @foreach($candidate->skill as $skill)
                  <li>{{ $skill->title }}</li>
                 @endforeach 
                </ul> 
              </div>

              <div class="section">
                <h2>Langues</h2>
                <p>
					       {{  $candidate->language }}
                </p>
              </div>
             
            </div>
            <div class="right-column">
              <div class="header">
                <h1> {{ $candidate->firstname }} <span class="text-blue text-uppercase">{{ $candidate->lastname }}</span></h1>
                <p>{{  $candidate->current_position }}</p>
                <ul class="infos">
                  <li><i class="icon fas fa-at text-blue"></i> <a href="mailto:contact@pgomba.com">{{$candidate->email }}</a></li>
                  <li><i class="icon fas fa-phone text-blue"></i> (+212) {{  $candidate->phone }}</li>
                  <li><i class="icon fas fa-at text-blue"></i>{{$candidate->city }}</li>
                </ul>
              </div>

              <div class="content">
                <div class="section">
                  <h2>Expériences <br><span class="text-blue">professionelles</span></h2>
                  <p>
                    {{  $candidate->experience }}
                  </p>

                <div class="section">
                  <h2>Études <br><span class="text-blue">& formations</span></h2>
                  <p>
					         {{  $candidate->study }}
                  </p>
                </div>
              </div>
            </div>
          </div>
      </body>
</html>