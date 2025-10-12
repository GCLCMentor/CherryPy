<?php

/**
 * @proyecto        CherryPy (parte de la suite CherryTools)
 *                  Un entorno de desarrollo (IDE) de Python que funciona en el navegador, impulsado por Skulpt.
 *                  La implementación de Python se ejecuta directamente en un navegador web, utilizando JavaScript.
 *                  Permite que los estudiantes escriban y ejecuten código Python en el lado del cliente, sin necesidad de plugins, preprocesamiento o un servidor.
 *                  El código Python se compila a JavaScript, lo que permite que se ejecute de forma instantánea en cualquier página web.
 * @archivo         index.php
 * @autor           Santos Martínez M. / Docente de Pensamiento Computacional
 * @creación        30-Sep-2024 · Última actualización: 08-Oct-2025.
 * @licencias
 *                  - Skulpt (MIT License) — https://github.com/skulpt/skulpt/blob/master/LICENSE
 *                  - CodeMirror (MIT License) — https://codemirror.net/LICENSE
 * @version         1.3
 * @tecnologías     Skulpt, CodeMirror.
 * @descripción     Este es el archivo principal del editor de código CherryPy.
 *                  Maneja la interfaz de usuario, la inicialización del editor,
 *                  la ejecución de código y la gestión de archivos tanto para
 *                  estudiantes como para el docente.
 */

include '../auth_check.php';

$userName = isset($_SESSION['name']) ? $_SESSION['name'] : 'Guest';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CherryPy Code Editor - GCLC</title>
    <link rel="icon" type="image/x-icon" href="images/favicon.ico">
    <link rel="stylesheet" href="css/styles.css?v=1.3.7">
    <link rel="stylesheet" href="css/simplescrollbars.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/codemirror.min.css">
    <!-- <link rel="stylesheet" href="theme/3024-day.css">
    <link rel="stylesheet" href="theme/3024-night.css">
    <link rel="stylesheet" href="theme/abbott.css">
    <link rel="stylesheet" href="theme/abcdef.css">
    <link rel="stylesheet" href="theme/ambiance.css">
    <link rel="stylesheet" href="theme/ayu-dark.css">
    <link rel="stylesheet" href="theme/ayu-mirage.css">
    <link rel="stylesheet" href="theme/base16-dark.css">
    <link rel="stylesheet" href="theme/bespin.css">
    <link rel="stylesheet" href="theme/base16-light.css">
    <link rel="stylesheet" href="theme/blackboard.css">
    <link rel="stylesheet" href="theme/cobalt.css">
    <link rel="stylesheet" href="theme/colorforth.css"> -->
    <link rel="stylesheet" href="theme/dracula.css">
    <!-- <link rel="stylesheet" href="theme/duotone-dark.css">
    <link rel="stylesheet" href="theme/duotone-light.css">
    <link rel="stylesheet" href="theme/eclipse.css">
    <link rel="stylesheet" href="theme/elegant.css">
    <link rel="stylesheet" href="theme/erlang-dark.css">
    <link rel="stylesheet" href="theme/gruvbox-dark.css">
    <link rel="stylesheet" href="theme/hopscotch.css">
    <link rel="stylesheet" href="theme/icecoder.css">
    <link rel="stylesheet" href="theme/isotope.css">
    <link rel="stylesheet" href="theme/juejin.css">
    <link rel="stylesheet" href="theme/lesser-dark.css">
    <link rel="stylesheet" href="theme/liquibyte.css">
    <link rel="stylesheet" href="theme/lucario.css">
    <link rel="stylesheet" href="theme/material.css">
    <link rel="stylesheet" href="theme/material-darker.css">
    <link rel="stylesheet" href="theme/material-palenight.css">
    <link rel="stylesheet" href="theme/material-ocean.css">
    <link rel="stylesheet" href="theme/mbo.css">
    <link rel="stylesheet" href="theme/mdn-like.css">
    <link rel="stylesheet" href="theme/midnight.css">
    <link rel="stylesheet" href="theme/monokai.css">
    <link rel="stylesheet" href="theme/moxer.css">
    <link rel="stylesheet" href="theme/neat.css">
    <link rel="stylesheet" href="theme/neo.css">
    <link rel="stylesheet" href="theme/night.css">
    <link rel="stylesheet" href="theme/nord.css">
    <link rel="stylesheet" href="theme/oceanic-next.css">
    <link rel="stylesheet" href="theme/panda-syntax.css">
    <link rel="stylesheet" href="theme/paraiso-dark.css">
    <link rel="stylesheet" href="theme/paraiso-light.css">
    <link rel="stylesheet" href="theme/pastel-on-dark.css">
    <link rel="stylesheet" href="theme/railscasts.css">
    <link rel="stylesheet" href="theme/rubyblue.css">
    <link rel="stylesheet" href="theme/seti.css">
    <link rel="stylesheet" href="theme/shadowfox.css">
    <link rel="stylesheet" href="theme/snazzy.css">
    <link rel="stylesheet" href="theme/snazzy-light.css">
    <link rel="stylesheet" href="theme/solarized.css">
    <link rel="stylesheet" href="theme/the-matrix.css">
    <link rel="stylesheet" href="theme/tomorrow-night-bright.css">
    <link rel="stylesheet" href="theme/tomorrow-night-eighties.css">
    <link rel="stylesheet" href="theme/ttcn.css">
    <link rel="stylesheet" href="theme/twilight.css">
    <link rel="stylesheet" href="theme/vibrant-ink.css">
    <link rel="stylesheet" href="theme/xq-dark.css">
    <link rel="stylesheet" href="theme/xq-light.css">
    <link rel="stylesheet" href="theme/yeti.css">
    <link rel="stylesheet" href="theme/idea.css">
    <link rel="stylesheet" href="theme/darcula.css">
    <link rel="stylesheet" href="theme/yonce.css">
    <link rel="stylesheet" href="theme/zenburn.css"> -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/codemirror.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/mode/python/python.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/split.js/1.6.0/split.min.js"></script>
    <script src="js/skulpt.min.js"></script>
    <script src="js/skulpt-stdlib.js"></script>
    <script src="js/simplescrollbars.js"></script>
    <script src="https://apis.google.com/js/api.js" async defer></script>
    <!-- <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/addon/edit/closebrackets.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/addon/comment/comment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/addon/scroll/simplescrollbars.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/addon/fold/foldgutter.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/addon/fold/foldcode.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/addon/fold/foldgutter.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/addon/fold/brace-fold.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/addon/fold/indent-fold.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/addon/dialog/dialog.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/addon/search/search.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/addon/search/searchcursor.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/addon/search/jump-to-line.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/addon/dialog/dialog.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/addon/selection/active-line.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/codemirror-addon-indent-guide@1.0.1/dist/indent-guide.min.js"></script>
</head>

<body>
<!-- <div style="background-color: #ffb86c; color: #282a36; padding: 10px; border-radius: 5px; margin: 10px; font-family: monospace; z-index: 9999; position: relative;">
    <strong>DEBUGGING INFO:</strong><br>
    <pre><?php print_r($_SESSION); ?></pre>
</div> -->
<div class="main-container">
    <div class="container-fluid">
        <div class="row gx-1 justify-content-center">
            <div class="col-md-6" style="flex:1; flex-direction:column; display:flex; justify-content:flex-end; padding-right:20px">
                <div><h2 style="font-family:Lato, Helvetica Neue, Helvetica, Arial, sans-serif; font-weight: bolder; flex:1; flex-direction:row; display:flex; justify-content:flex-start; padding:0 0 0 20px; margin:5px 0 0 0"><span style="color: #FFFFFF; font-weight: lighter;"><span style="color: #f00">Cherry</span>py</span></h2></div>
                <div><h5 style="font-family:Lato, Helvetica Neue, Helvetica, Arial, sans-serif; font-weight:lighter; flex:1; flex-direction:row; display:flex; justify-content:flex-start; padding:0 0 0 20px; margin:5px 0 10px 0; color: white ">Python that runs in your browser!</h5></div>
            </div>
            <div class="col-md-6" style="flex:1; flex-direction:row; display:flex; justify-content:flex-end; padding-right:20px; align-content: flex-end; flex-wrap: wrap;">
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="col-md-12">
            <div class="row gx-1 justify-content-end">
                <div class="col-md-2" style="flex:1; flex-direction:row; display:flex; justify-content:flex-end; padding-right:20px">
                </div>
                <div class="col-md-3" style="flex:1; flex-direction:row; display:flex; justify-content:flex-end; padding-right:20px">
                </div>
                <div class="col-md-7" style="flex:2; flex-direction:row; display:flex; justify-content:flex-end; padding-right:20px; height:40px">
                    <button style="margin-left:10px; font-size: smaller; height:34px" type="button" class="run" onclick="runCode()"> <span style='font-size:19px;'>&#11208;</span> Run Code</button>
                    <button style="margin-left:10px; font-size: small; height:34px" type="button" class="clear" onclick="clearOutput()"> <span style='font-size:19px;'>&#8635;</span> Clear</button>
                    <button style="margin-left:10px; font-size: small; height:34px" type="button" class="new" onclick="newSession()"> <span style='font-size:19px;'>&#11199;</span> New Code</button>
                    <button id="my-files-button" style="font-size: small; margin-left:10px; height:34px; margin-bottom: 2px" type="button" class="my-files"> <span style='font-size:19px;'>&#128193;</span> My Files</button>
                    <?php if (isset($_SESSION['user']) && strtolower($_SESSION['user']) == 'smartinezm@gimnasioloscerezos.edu.co'): ?>
                        <button id="teacher-dashboard-button" style="font-size: small; margin-left:10px; height:34px; margin-bottom: 2px" type="button" class="my-files">
                            <span style='font-size:19px;'>&#128270;</span> Teacher Panel
                        </button>
                        <button id="replay-button" style="font-size: small; margin-left:10px; height:34px; display: none;" type="button" class="replay">
                            <span style='font-size:15px;'>&#9203;</span> REPLAY
                        </button>
                    <?php endif; ?>
                    <!-- <button style="margin-left:10px; height:34px; font-size: smaller" type="button" class="colab" onclick="redirectColab()"> <svg width="24" height="24" viewBox="0 0 1000 1000" xmlns="http://www.w3.org/2000/svg"><path d=" M 665 375C 633 375 602 388 579 411C 556 434 543 465 543 498C 543 530 556 561 579 584C 602 607 633 620 665 620C 698 620 729 607 752 584C 775 561 788 530 788 498C 788 430 733 375 665 375C 665 375 665 375 665 375M 338 261C 390 261 440 278 481 310C 481 310 424 411 424 411C 401 388 370 375 338 375C 305 375 274 388 251 411C 228 434 215 465 215 498C 215 530 228 561 251 584C 274 607 305 620 338 620C 369 620 399 608 422 587C 422 587 480 686 480 686C 439 717 389 734 338 734C 275 734 215 709 171 665C 126 620 101 560 101 498C 101 367 207 261 338 261C 338 261 338 261 338 261M 665 261C 796 261 902 367 902 498C 902 628 796 734 665 734C 603 734 543 709 498 665C 454 620 429 560 429 498C 429 367 535 261 665 261C 665 261 665 261 665 261"/></svg> Google Colab</button> -->
                    <button style="margin-left:10px; height:36px; padding-top:5px; font-size: small;" type="button" class="colab" onclick="redirectColab()">
                        <svg width="22" height="22" viewBox="0 0 1000 1000" xmlns="http://www.w3.org/2000/svg">
                            <path fill="#F9AB00" d="M 338 261 C 390 261 440 278 481 310 C 481 310 424 411 424 411 C 401 388 370 375 338 375 C 305 375 274 388 251 411 C 228 434 215 465 215 498 C 215 530 228 561 251 584 C 274 607 305 620 338 620 C 369 620 399 608 422 587 C 422 587 480 686 480 686 C 439 717 389 734 338 734 C 275 734 215 709 171 665 C 126 620 101 560 101 498 C 101 367 207 261 338 261 M 665 261 C 796 261 902 367 902 498 C 902 628 796 734 665 734 C 603 734 543 709 498 665 C 454 620 429 560 429 498 C 429 367 535 261 665 261"/>
                            <path fill="#F47AB4" d="M 665 375 C 633 375 602 388 579 411 C 556 434 543 465 543 498 C 543 530 556 561 579 584 C 602 607 633 620 665 620 C 698 620 729 607 752 584 C 775 561 788 530 788 498 C 788 430 733 375 665 375"/>
                        </svg>
                        Google Colab
                    </button>
                </div>
            </div>
        </div>
        <div class="resizable-container">
            <div class="resizable-panel" id="editor-panel">
                <div id="code-editor" style="height: 100%; display: flex; flex-direction: column;">
                    <p style="font-family: Lato, Helvetica Neue, Helvetica, Arial, sans-serif; font-size:18px; font-weight: lighter; justify-content: flex-start; padding: 0 0 0 5px; margin: -4px 0 3px 0">
                        Code Editor
                    </p>
                </div>
            </div>

            <div id="drag-bar"></div>

            <div class="resizable-panel" id="output-panel">
                <div class="output-container">
                    <p style="font-family: Lato, Helvetica Neue, Helvetica, Arial, sans-serif; font-size:18px; font-weight: lighter; justify-content: flex-start; padding: 0 0 0 5px; margin: -3px 0 7px 0">
                        Output
                    </p>
                    <div id="output"></div>
                    <div id="input-container" style="display: none;">
                        <input type="text" id="user-input-field" placeholder="Type here and press Enter......">
                        <button style="font-size: 13px; margin-left:10px; height:35px; align-self:end; margin-bottom: 2px" type="button" id="submit-input-button">Enter</button>
                    </div>
                    <div id="drag"></div>
                </div>

                <div id="turtleModal" class="modal-turtle">
                    <div id="turtleModalHeader" class="modal-header">
                        &#128034; Turtle Graphics
                        <span id="closeTurtleModal" class="close-button">&times;</span>
                    </div>
                    <div id="turtle-canvas" class="modal-body"></div>
                </div>
            </div>

        </div>
        <div class="row gx-1 justify-content-center">
            <div class="col-md-1" style="flex:1; flex-direction:row; display:flex; justify-content:flex-start; padding:20px 15px 0 20px">
                <!-- <label for="theme-selector" style="margin:10px 0 0 20px; font-family:Lato, Helvetica Neue, Helvetica, Arial, sans-serif; font-weight:lighter; font-size:small; align-self:end">Theme:</label>
                <select style="height:20px; font-size:x-small; margin:20px 0 0 10px; background:#ededed; border:0; border-color:#ededed " id="theme-selector">
                    <option selected value="blackboard">default</option>
                    &lt;!&ndash; <option value="3024-day">3024-day</option> &ndash;&gt;
                    <option value="3024-night">3024-night</option>
                    <option value="abbott">abbott</option>
                    <option value="abcdef">abcdef</option>
                    <option value="ambiance">ambiance</option>
                    <option value="ayu-dark">ayu-dark</option>
                    <option value="ayu-mirage">ayu-mirage</option>
                    <option value="base16-dark">base16-dark</option>
                    &lt;!&ndash; <option value="base16-light">base16-light</option> &ndash;&gt;
                    <option value="bespin">bespin</option>
                    <option value="blackboard">blackboard</option>
                    <option value="cobalt">cobalt</option>
                    <option value="colorforth">colorforth</option>
                    <option value="darcula">darcula</option>
                    <option value="dracula">dracula</option>
                    <option value="duotone-dark">duotone-dark</option>
                    &lt;!&ndash; <option value="duotone-light">duotone-light</option> &ndash;&gt;
                    &lt;!&ndash; <option value="eclipse">eclipse</option> &ndash;&gt;
                    &lt;!&ndash; <option value="elegant">elegant</option> &ndash;&gt;
                    <option value="erlang-dark">erlang-dark</option>
                    <option value="gruvbox-dark">gruvbox-dark</option>
                    <option value="hopscotch">hopscotch</option>
                    <option value="icecoder">icecoder</option>
                    &lt;!&ndash; <option value="idea">idea</option> &ndash;&gt;
                    <option value="isotope">isotope</option>
                    &lt;!&ndash; <option value="juejin">juejin</option> &ndash;&gt;
                    <option value="lesser-dark">lesser-dark</option>
                    <option value="liquibyte">liquibyte</option>
                    <option value="lucario">lucario</option>
                    <option value="material">material</option>
                    <option value="material-darker">material-darker</option>
                    <option value="material-palenight">material-palenight</option>
                    <option value="material-ocean">material-ocean</option>
                    <option value="mbo">mbo</option>
                    <option value="mdn-like">mdn-like</option>
                    <option value="midnight">midnight</option>
                    <option value="monokai">monokai</option>
                    <option value="moxer">moxer</option>
                    &lt;!&ndash; <option value="neat">neat</option> &ndash;&gt;
                    &lt;!&ndash; <option value="neo">neo</option> &ndash;&gt;
                    <option value="night">night</option>
                    <option value="nord">nord</option>
                    <option value="oceanic-next">oceanic-next</option>
                    <option value="panda-syntax">panda-syntax</option>
                    <option value="paraiso-dark">paraiso-dark</option>
                    &lt;!&ndash; <option value="paraiso-light">paraiso-light</option> &ndash;&gt;
                    <option value="pastel-on-dark">pastel-on-dark</option>
                    <option value="railscasts">railscasts</option>
                    <option value="rubyblue">rubyblue</option>
                    <option value="seti">seti</option>
                    <option value="shadowfox">shadowfox</option>
                    <option value="solarized dark">solarized dark</option>
                    <option value="solarized light">solarized light</option>
                    &lt;!&ndash; <option value="the-matrix">the-matrix</option> &ndash;&gt;
                    <option value="tomorrow-night-bright">tomorrow-night-bright</option>
                    <option value="tomorrow-night-eighties">tomorrow-night-eighties</option>
                    &lt;!&ndash; <option value="ttcn">ttcn</option> &ndash;&gt;
                    <option value="twilight">twilight</option>
                    <option value="vibrant-ink">vibrant-ink</option>
                    &lt;!&ndash; <option value="xq-dark">xq-dark</option> &ndash;&gt;
                    &lt;!&ndash; <option value="xq-light">xq-light</option> &ndash;&gt;
                    <option value="yeti">yeti</option>
                    <option value="yonce">yonce</option>
                    <option value="zenburn">zenburn</option>
                </select>-->
                <img class=image src="images/logo_cerezos_white.png" alt="Gimnasio Campestre Los Cerezos" width="55px" height="67px"><p style="font-family:Lato, Helvetica Neue, Helvetica, Arial, sans-serif; font-size: smaller; font-weight:lighter; flex:1; flex-direction:row; display:flex; justify-content:flex-start; padding:20px 0 0 20px; margin:10px 0 0 0; color: white ">Gimnasio Campestre Los Cerezos - 2024-2025<br>Powered by Mr. Santos M. - Coding Area Teacher</p>
                <div class="col-md-2" style="flex:1; flex-direction:row; display:flex; justify-content:flex-end; padding: 20px 0 0 20px">
                    <!-- <button style="margin-left:10px; height:34px; font-size: smaller" type="button" class="colab" onclick="redirectColab()"> <svg width="24" height="24" viewBox="0 0 1000 1000" xmlns="http://www.w3.org/2000/svg"><path d=" M 665 375C 633 375 602 388 579 411C 556 434 543 465 543 498C 543 530 556 561 579 584C 602 607 633 620 665 620C 698 620 729 607 752 584C 775 561 788 530 788 498C 788 430 733 375 665 375C 665 375 665 375 665 375M 338 261C 390 261 440 278 481 310C 481 310 424 411 424 411C 401 388 370 375 338 375C 305 375 274 388 251 411C 228 434 215 465 215 498C 215 530 228 561 251 584C 274 607 305 620 338 620C 369 620 399 608 422 587C 422 587 480 686 480 686C 439 717 389 734 338 734C 275 734 215 709 171 665C 126 620 101 560 101 498C 101 367 207 261 338 261C 338 261 338 261 338 261M 665 261C 796 261 902 367 902 498C 902 628 796 734 665 734C 603 734 543 709 498 665C 454 620 429 560 429 498C 429 367 535 261 665 261C 665 261 665 261 665 261"/></svg> Google Colab</button> -->
                </div>
            </div>
            <!--
            <div class="col-md-6" style="flex:1; flex-direction:row; display:flex; justify-content:flex-end; padding:40px 15px 0 0; align-items: flex-start;">
                <div id="input-form" style="flex:1; flex-direction:row; display:flex; justify-content:flex-end; padding-right:0; flex-wrap: no-wrap">
                        <label for="course-name" style = "margin: 10px 0 0 20px; font-family: Lato, Helvetica Neue, Helvetica, Arial, sans-serif; font-weight: lighter; align-self:end">Course:</label>
                        <input style="height:25px; margin:15px 0 0 10px; width: 120px" type="text" id="course-name" placeholder="Enter your course"><br>
                    <label for="course-selector" style="margin:10px 0 0 20px; font-family:Lato, Helvetica Neue, Helvetica, Arial, sans-serif; font-weight:lighter; font-size:small; align-self:end">Course:</label>
                    <select style="height:25px; margin:15px 0 0 10px; background:#ededed; font-size:small; border:0; border-color:#ededed" id="course-selector">
                        <option value=""></option>
                        <option value="free">free</option>
                        <option value="6A">6th A</option>
                        <option value="6B">6th B</option>
                        <option value="7A">7th A</option>
                        <option value="7B">7th B</option>
                    </select>

                    <label for="student-name" style = "margin: 10px 0 0 20px; font-family: Lato, Helvetica Neue, Helvetica, Arial, sans-serif; font-weight: lighter; font-size:small; align-self:end">Student:</label>
                    <input style="height:25px; margin:15px 0 0 10px; width: 150px; background:#ededed; font-size:small; border:0; border-color:#ededed" type="text" id="student-name" value="<?php echo htmlspecialchars($userName); ?>" readonly><br>

                    <label for="exercise-name" style = "margin: 10px 0 0 20px; font-family: Lato, Helvetica Neue, Helvetica, Arial, sans-serif; font-weight: lighter; font-size:small; align-self:end">Exercise:</label>
                    <input style="height:25px; margin:15px 0 0 10px; width: 150px; background:#ededed; font-size:small; border:0; border-color:#ededed" type="text" id="exercise-name" placeholder="Enter exercise name"><br>

                    
                    <button style="font-size: small; margin-left:30px !important; height:35px; align-self:end; margin-bottom: 2px" type="button" class="save" onclick="saveCode()"> <span style='font-size:15px;'>&#9112;</span> Save</button>
                    <button id="download-button" style="font-size: small; margin-left:10px; height:35px; align-self:end; margin-bottom: 2px" type="button" class="download" onclick="downloadFile()"> <span style='font-size:15px;'>&#8628;</span> Download .py</button>
                    <button id="share-button" style="font-size: small; margin-left:10px; height:35px; align-self:end; margin-bottom: 2px" type="button" class="share" onclick="shareURL()"> <span style='font-size:15px;'>&#8644;</span> Share URL</button>
                </div>
            </div>
            -->

            <div class="col-md-6" style="flex:1; flex-direction:row; display:flex; justify-content:flex-end; padding:25px 15px 0 0; align-items: flex-start;">
                <div id="input-form">
                    <div class="form-fields-group">
                        <div class="form-group">
                            <label for="course-selector">Course:</label>
                            <select style="width: 70px;" id="course-selector">
                                <option value=""></option>
                                <option value="free">free</option>
                                <option value="6A">6th A</option>
                                <option value="6B">6th B</option>
                                <option value="7A">7th A</option>
                                <option value="7B">7th B</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="student-name">Student:</label>
                            <input style="width: 170px;" type="text" id="student-name" value="<?php echo htmlspecialchars($userName); ?>" readonly>
                        </div>

                        <div class="form-group">
                            <label for="exercise-name">Exercise:</label>
                            <input style="width: 170px;" type="text" id="exercise-name" placeholder="Enter exercise name">
                        </div>
                    </div>

                    <div class="form-buttons-group">
                        <button style="margin-left:10px; font-size: smaller; height:34px" type="button" class="save" onclick="saveCode()"> <span style='font-size:19px;'>&#9112; </span> Save</button>
                        <button style="margin-left:10px; font-size: smaller; height:34px" id="download-button" type="button" class="download" onclick="downloadFile()"> <span style='font-size:19px;'>&#8628; </span> Download .py</button>
                        <button style="margin-left:10px; font-size: smaller; height:34px" id="share-button" type="button" class="share" onclick="shareURL()"> <span style='font-size:19px;'>&#8644; </span> Share URL</button>
                    </div>
                </div>
            </div>

        </div>

        <footer>
            <div class="container">
                <div class="row">
                    <div class="col-xs-12 text-center"></div>
                </div>
            </div>
        </footer>
    </div>

    <script>
    // Esta constante global le dirá a nuestro JavaScript si el usuario actual es el docente.
    const IS_TEACHER = <?php echo (isset($_SESSION['user']) && strtolower($_SESSION['user']) == 'smartinezm@gimnasioloscerezos.edu.co') ? 'true' : 'false'; ?>;
    </script>

    <script>
        const drag = document.getElementById('drag');
        const output = document.getElementById('output');
        const turtleCanvas = document.getElementById('turtle-canvas');
        // --- ¡NUEVO! Variable global para el nombre de archivo válido ---
        let currentFilename = null;
        let isCodeSaved = false; // <-- Rastrea si el código actual está guardado o no.

        let isDragging = false;

        drag.addEventListener('mousedown', function (e) {
            isDragging = true;
        });

        document.addEventListener('mousemove', function (e) {
            if (!isDragging) return;
            const containerHeight = document.querySelector('.output-container').offsetHeight;
            const offsetY = e.clientY - document.querySelector('.output-container').offsetTop;
            const percentage = (offsetY / containerHeight) * 100;
            output.style.height = percentage + '%';
            turtleCanvas.style.height = (100 - percentage) + '%';
        });

        document.addEventListener('mouseup', function () {
            isDragging = false;
        });

        let isRunning = false; // Flag to track execution state
        let shouldStop = false; // Flag to indicate if execution should stop

        var replayData = [];

        // Creamos una variable usando el valor de la variable PHP $isTeacher
        // PHP escribirá 'true' o 'false' directamente en el script.
        const isUserTeacher = <?php echo (isset($_SESSION['user']) && strtolower($_SESSION['user']) == 'smartinezm@gimnasioloscerezos.edu.co') ? 'true' : 'false'; ?>;

        // Creamos un objeto base con los atajos de teclado para todos los usuarios
        let keymap = {
            "Ctrl-7": "toggleComment",
            "Ctrl-F": "findPersistent",
            "Ctrl-H": "replace",
            "Shift-Tab": "indentLess"
        };

        // Si el usuario es el docente, añadimos el atajo especial "Ctrl-M"
        if (isUserTeacher) {
            keymap["Ctrl-M"] = function(cm) {
                const cursor = cm.getCursor();
                const teacherComment = "# 👨‍🏫💬 Teacher's comment: \n";
                cm.replaceRange(teacherComment, { line: cursor.line, ch: 0 });
            };
        }

        // --- LÓGICA INTELIGENTE PARA LA TECLA ENTER! ---
        keymap["Enter"] = function(cm) {
            const cursor = cm.getCursor();
            const line = cm.getLine(cursor.line);

            // REGLA 1: "Sentido Común" para escapar de un bloque.
            // Si la línea actual está completamente vacía (solo espacios),
            // el usuario quiere salir. Rompemos la indentación.
            if (line.trim() === "") {
                // Reemplazamos los espacios de la línea actual por un simple salto de línea.
                cm.replaceRange("\n", { line: cursor.line, ch: 0 }, cursor);
                return; // Misión cumplida, no hacemos nada más.
            }

            // REGLA 2: "Sentido Común" para insertar una línea arriba.
            // Si el cursor está al principio de cualquier línea con contenido,
            // el usuario quiere un espacio limpio arriba, no una indentación fantasma.
            if (cursor.ch === 0) {
                cm.replaceRange("\n", { line: cursor.line, ch: 0 });
                return; // Misión cumplida.
            }

            // PARA TODOS LOS DEMÁS CASOS (líneas con código, líneas que terminan en ':', etc.)
            // le pasamos el control al comportamiento por defecto del editor, que es perfecto.
            return CodeMirror.Pass;
        };

        const editor = CodeMirror(document.getElementById('code-editor'), {
            /*value: `# This is just an initial code snippet that can be helpful for you.\n# You can delete it to start your own project.\n\nimport turtle\n\n# Print a welcome message\nprint("Welcome to CherryPy Web Code Editor!")\n\n# Set up the screen\ns = turtle.Screen()\ns.setup(400,400)\ns.bgcolor("#f8f8f8")\n\n# Set up the turtle\nt = turtle.Turtle()\nt.speed(3)  # 1:slowest, 3:slow, 5:normal, 10:fast, 0:fastest\n\n# Draw a square\nfor i in range(4):\n\tt.forward(100)\n\tt.left(90)\n\n# Finish turtle graphics\nturtle.done()`,*/
            mode: "python",
            lineNumbers: true,
            theme: "dracula",
            lineWrapping: true,  // Enable line wrapping
            indentUnit: 4,
            tabSize: 4,
            scrollbarStyle: "simple",
            inputStyle: "textarea",
            cursorBlinkRate: 300,
            autocorrect: true,
            matchBrackets: true,
            closeBrackets: true,
            extraKeys: keymap, // Usamos nuestro objeto de atajos construido dinámicamente
            foldGutter: true,
            gutters: ["CodeMirror-linenumbers", "CodeMirror-foldgutter"],
            //indentGuide: true,
            indentGuide: {
                // Le decimos al addon que SÍ queremos resaltar el bloque activo.
                highlightActive: true
            },
            styleActiveLine: true,
            smartIndent: true
        });

        // --- THIS BLOCK FIX THE SCROLLING ---
        editor.on("change", function() {
            editor.scrollIntoView({line: editor.getCursor().line, ch: 0}, 50);
        });

        editor.on('change', function(instance, changeObj) {
            // No grabar los cambios que vienen de la carga inicial de un archivo
            if (changeObj.origin !== 'setValue') {
                const snapshot = {
                    time: new Date().getTime(), // La hora exacta en milisegundos
                    code: instance.getValue()   // El código completo en ese instante
                };
                replayData.push(snapshot);
            }
        });

        // Se activa cada vez que el código en el editor es modificado.
        editor.on('change', function() {
            // Si el estado era "guardado", lo cambia a "no guardado"
            // y deshabilita los botones.
            isCodeSaved = false;
        });

        // Check if it's a new session
        const urlParams = new URLSearchParams(window.location.search);
        const isNewSession = urlParams.get('new_session');

        if (isNewSession === 'true') {
            // Set empty content for new session
            editor.setValue('');
        } else {
            // Set default content for normal load
            editor.setValue(`# Welcome! This sample code demonstrates a basic Turtle graphics drawing. Feel free to experiment with it or replace it with your own code to get started.\n\nimport turtle\n\n# Print a welcome message\nprint("Welcome to CherryPy Web Code Editor!")\n\n# Set up the screen\ns = turtle.Screen()\ns.setup(400,400)\ns.bgcolor("#f8f8f8")\n\n# Set up the turtle\nt = turtle.Turtle()\nt.speed(3)  # 1:slowest, 3:slow, 5:normal, 10:fast, 0:fastest\n\n# Draw a square\nfor i in range(4):\n\tt.forward(100)\n\tt.left(90)\n\n# Finish turtle graphics\nturtle.done()\n`);
        }

        /*document.getElementById('theme-selector').addEventListener('change', function () {
            const theme = this.value;
            editor.setOption('theme', theme);
        });*/

        function outf(text) {
            const outputArea = document.getElementById("output");
            // Replace escape sequences with HTML equivalents
            const formattedText = text
                .replace(/\\/g, '\\')  // Backslash
                .replace(/\'/g, '&#39;') // Single Quote
                .replace(/\"/g, '&quot;') // Double Quote
                .replace(/\n/g, '<br>')  // New Line
                .replace(/\r/g, '')      // Carriage Return (optional, often not needed)
                .replace(/\t/g, '&nbsp;&nbsp;&nbsp;&nbsp;') // Tab
                .replace(/\b/g, '')     // Backspace (optional, often not needed)
                .replace(/ /g, '&nbsp;'); // Space
            outputArea.innerHTML += formattedText;
        }

        function builtinRead(x) {
            if (Sk.builtinFiles === undefined || Sk.builtinFiles["files"][x] === undefined)
                throw "Error reading file: '" + x + "'";
            return Sk.builtinFiles["files"][x];
        }

        function runCode() {
            const prog = editor.getValue();
            const outputArea = document.getElementById("output");
            const turtleModal = document.getElementById('turtleModal'); // El div de la ventana flotante
            const turtleCanvas = document.getElementById('turtle-canvas'); // El lienzo dentro de la ventana

            // --- ELEMENTOS PARA EL NUEVO INPUT ---
            const inputContainer = document.getElementById('input-container');
            const inputField = document.getElementById('user-input-field');
            const submitButton = document.getElementById('submit-input-button');

            // 2. LIMPIAR SALIDAS ANTERIORES
            outputArea.innerHTML = ""; // Limpia la consola de texto
            if(turtleCanvas) turtleCanvas.innerHTML = ""; // Limpia el lienzo de Turtle anterior

            // 3. --- LÓGICA CONDICIONAL PARA TURTLE (NO SE CAMBIA) ---
            // Revisa si el código del estudiante incluye "import turtle".
            if (prog.includes("import turtle") || prog.includes("from turtle import")) {
                // Si lo incluye, redirige la salida gráfica al lienzo de la ventana modal.
                (Sk.TurtleGraphics || (Sk.TurtleGraphics = {})).target = "turtle-canvas";
                // Y lo más importante, hace visible la ventana modal.
                turtleModal.style.display = 'block';
            } else {
                // Si el código NO incluye "import turtle", se asegura de que la ventana modal esté oculta.
                turtleModal.style.display = 'none';
            }

            // 4. --- CONFIGURACIÓN DE SKULPT (CON EL NUEVO INPUTFUN) ---
            Sk.pre = "output";
            Sk.configure({
                output: outf,
                read: builtinRead,
                // --- INICIO DE LA NUEVA LÓGICA DE INPUT ---
                inputfun: function (prompt) {
                    return new Promise((resolve, reject) => {
                        // Muestra el prompt (ej: "Escribe tu nombre: ") en la consola
                        outputArea.innerHTML += prompt;

                        // Muestra el campo de texto y el botón
                        inputContainer.style.display = 'flex';
                        inputField.focus();

                        // Función que se ejecutará cuando el usuario envíe su respuesta
                        const submitHandler = () => {
                            const userInput = inputField.value;

                            // Muestra la respuesta del usuario en la consola
                            outputArea.innerHTML += userInput + '<br>';

                            // Limpia y oculta el campo de texto
                            inputField.value = '';
                            inputContainer.style.display = 'none';

                            // Elimina los "oyentes" para que no se acumulen
                            submitButton.removeEventListener('click', submitHandler);
                            inputField.removeEventListener('keydown', keydownHandler);

                            // Resuelve la promesa, devolviendo la respuesta a Skulpt
                            resolve(userInput);
                        };

                        // Función para detectar la tecla "Enter"
                        const keydownHandler = (event) => {
                            if (event.key === "Enter") {
                                event.preventDefault(); // Evita el comportamiento por defecto de la tecla Enter
                                submitHandler();
                            }
                        };

                        // Asigna los "oyentes" de eventos
                        submitButton.addEventListener('click', submitHandler);
                        inputField.addEventListener('keydown', keydownHandler);
                    });
                },
                // --- FIN DE LA NUEVA LÓGICA DE INPUT ---
                inputfunTakesPrompt: true  // Ensure this is set to true
            });

            // 5. --- LÓGICA DE EJECUCIÓN CON PROMESAS (NO SE CAMBIA) ---
            isRunning = true; // Set the flag to true
            shouldStop = false; // Reset the stop flag

            const myPromise = Sk.misceval.asyncToPromise(() =>
                Sk.importMainWithBody("<stdin>", false, prog, true)
            );

            myPromise.then(
                (mod) => {
                    console.log("Execution successful.");
                    isRunning = false; // Reset the flag,
                },
                (err) => {
                    // Enhanced error handling
                    const errorMessage = `Error: ${err.toString()}`;
                    outputArea.innerHTML += `<span style="color: red;">${errorMessage}</span><br>`;
                    isRunning = false; // Reset the flag
                }
            );

            // Check for the stop condition during execution
            const checkStopCondition = setInterval(() => {
                if (shouldStop) {
                    console.log("Execution stopped.");
                    isRunning = false; // Reset the flag
                    clearInterval(checkStopCondition); // Stop checking
                }
            }, 100); // Check every 100ms
        }


        function clearOutput() {
            // Limpia la consola y la ventana turtle
            const outputArea = document.getElementById("output");
            const turtleCanvas = document.getElementById("turtle-canvas");
            // Restaura el ancho del panel del editor al 55%
            document.getElementById('editor-panel').style.width = '55%';
            // - Oculta la ventana modal de Turtle
            document.getElementById('turtleModal').style.display = 'none';

            // Clear the content of the output and turtle canvas
            outputArea.innerHTML = '';
            turtleCanvas.innerHTML = '';

            // Busca el contenedor del input y lo oculta.
            const inputContainer = document.getElementById('input-container');
            if (inputContainer) {
                inputContainer.style.display = 'none';
            }
        }

        function stopExecution() {
            if (isRunning) {
                shouldStop = true; // Set the flag to stop execution
                alert("Execution will stop after the current operation.");
            }
        }

        // Declaración de la variable global
        let filename;
        let urlTemp;

        function saveCode() {
            const code = editor.getValue(); // Obtener el código del editor
            const courseName = document.getElementById("course-selector").value;
            const studentName = document.getElementById("student-name").value;
            const exerciseName = document.getElementById("exercise-name").value;

            // Validar que los campos course-selector y exercise-name no estén vacíos o sean solo espacios
            if (!courseName || courseName.trim() === "") {
                alert("\nOops! . . . \nThe 'Course' field is required and cannot be empty.");
                /*Swal.fire({
                    icon: 'error', // Puedes usar 'success', 'warning', 'error', 'info'
                    title: 'Oops...',
                    text: 'The 'Course' field is required and cannot be empty.',
                    confirmButtonColor: '#ff5555' // Usa los colores de tu tema
                });*/
                return; // Detener la ejecución si el campo está vacío
            }

            if (!exerciseName || exerciseName.trim() === "") {
                alert("\nOops! . . . \nThe 'Exercise' field is required and cannot be empty or just spaces.");
                return; // Detener la ejecución si el campo está vacío o solo tiene espacios
            }

            // Función para limpiar caracteres especiales
            function cleanString(str) {
                return str
                    .replace(/[ñáéíóúÁÉÍÓÚ]/g, char => {
                        const replacements = {
                            'ñ': 'n', 'á': 'a', 'é': 'e', 'í': 'i', 'ó': 'o', 'ú': 'u',
                            'Á': 'A', 'É': 'E', 'Í': 'I', 'Ó': 'O', 'Ú': 'U'
                        };
                        return replacements[char] || char;
                    }) // Reemplazar caracteres especiales
                    .replace(/\s+/g, '-') // Reemplazar espacios por guiones
                    .replace(/[^a-zA-Z0-9-_]/g, ''); // Eliminar caracteres no válidos
            }

            // Limpiar los nombres
            const cleanStudentName = cleanString(studentName);
            const cleanCourseName = cleanString(courseName);
            const cleanExerciseName = cleanString(exerciseName);

            // --- ¡CAMBIO PRINCIPAL AQUÍ! ---
            // Generamos el nombre de archivo ESTABLE, sin el timestamp.
            // Este será el nombre del archivo "maestro".
            const filename = `${cleanCourseName}_${cleanStudentName}_${cleanExerciseName}.py`;
            const replayFilename = `${cleanCourseName}_${cleanStudentName}_${cleanExerciseName}.replay.json`;

            // Guardar en el servidor
            fetch('save_code.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ code: code, filename: filename })
            })
                .then(response => {
                    console.log('Response status:', response.status);
                    return response.json();
                })
                .then(data => {
                    if (data.authUrl) {
                        // Redirigir al usuario a la URL de autorización
                        window.location.href = data.authUrl;
                    } else if (data.error) {
                        alert('\nOops! . . . \nError saving file on server: ' + data.error);
                    } else {
                        alert(`\nOk! . . . \nFile saved on server successfully! \n\nNamed as: \n${filename}`);

                        // --- LÓGICA AÑADIDA ---
                        currentFilename = filename; // Guardamos el nombre válido
                        document.getElementById('download-button').disabled = false; // Habilitamos el botón
                        document.getElementById('share-button').disabled = false; // Habilitamos el botón
                        isCodeSaved = true; // <-- Valida que el código ha sido guardado.

                        // --- MEJORA DE USABILIDAD ---
                        // Actualizamos la URL del navegador para que refleje el archivo guardado,
                        // sin necesidad de recargar la página.
                        const newUrl = `${window.location.protocol}//${window.location.host}${window.location.pathname}?file=${encodeURIComponent(filename)}`;
                        window.history.pushState({ path: newUrl }, '', newUrl);
                    }

                /*.then(data => {
                    if (data.error) {
                        alert('Error saving code on server: \n' + data.error);
                    } else {
                        alert(`Code saved on server successfully!\nNamed as: ${filename}.`);
                        console.log('File URL:', data.url);
                        if (data.driveFileId) {
                            console.log('Google Drive File ID:', data.driveFileId);
                        }
                    }*/

                /*.then(data => {
                    console.log('Response data:', data);
                    if (data.url) {
                        alert(`Code saved! Named as: ${filename}`);
                    } else {
                        alert('Error saving code: ' + data.error);
                    }*/
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('\nOops! . . . \nError saving file at the server.');
                });
                if (replayData.length > 0) {
                    fetch('save_replay.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded', },
                        body: `filename=${encodeURIComponent(replayFilename)}&data=${encodeURIComponent(JSON.stringify(replayData))}`
                    })
                        .then(response => response.text())
                        .then(data => {
                            console.log('Replay save response:', data); // Muestra la respuesta del guardado del replay
                        })
                        .catch(error => console.error('Error saving .replay file:', error));
                }
        }

        function downloadFile() {
            if (!currentFilename) {
                alert("\nOops! . . . \nYou must \'SAVE\' the file first before downloading.");
                return;
            }

            // Verificamos si el código ha sido guardado primero.
            if (!isCodeSaved) {
                alert("\nOops! . . . \nChanges have been made to your code. \n\nYou must \'SAVE\' these changes on the server before downloading the file.");
                return; // Detenemos la función aquí
            }

            const code = editor.getValue(); // Get the code from the editor
            const blob = new Blob([code], {type: 'text/python' }); // Create a Blob from the code
            const url = URL.createObjectURL(blob); // Create a URL for the Blob
            const a = document.createElement('a'); // Create a temporary anchor element
            a.href = url; // Set the URL as the href
            a.download = currentFilename; // Set the file name
            document.body.appendChild(a); // Append the anchor to the body
            a.click(); // Programmatically click the anchor to trigger the download
            document.body.removeChild(a); // Remove the anchor from the document
            URL.revokeObjectURL(url); // Release the Blob URL
        }

        /*function shareURL() {
            const code = editor.getValue(); // Get the code from the editor
            const blob = new Blob([code], { type: 'text/python' }); // Create a Blob from the code
            const url = URL.createObjectURL(blob); // Create a URL for the Blob
            const a = document.createElement('a'); // Create a temporary anchor element
            a.href = url; // Set the URL as the href
            a.download = 'shared_code.py'; // Set the file name
            document.body.appendChild(a); // Append the anchor to the body
            a.click(); // Programmatically click the anchor to trigger the download
            document.body.removeChild(a); // Remove the anchor from the document
            URL.revokeObjectURL(url); // Release the Blob URL
        }*/

        function shareURL() {
            if (!currentFilename) {
                alert("\nOops! . . . \nYou must \'SAVE\' the file first before sharing.");
                return;
            }

            // Verificamos si el código ha sido guardado primero.
            if (!isCodeSaved) {
                alert("\nOops! . . . \nChanges have been made to your code. \n\nYou must \'SAVE\' these changes on the server before share the file.");
                return; // Detenemos la función aquí
            }

            // Assuming the filename is already saved on the server
            /*fetch(`/get_code.php?file=${encodeURIComponent(filename)}`, {
                method: 'GET'
            })
                .then(response => {
                    if (response.ok) {
                        return response.json();
                    } else {
                        throw new Error('File not found');
                    }
                })
                .then(data => {
                    alert(`Code shared! Access it at: ${data.url}`);
                    navigator.clipboard.writeText(data.url); // Copy the URL to clipboard
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error sharing code.');
                });*/

                /*const currentURL = window.location.origin.toString(); // Get the full URL of the current page
                console.log(currentURL); // Log the URL to the console

                // Crear URL segura con encodeURIComponent
                urlTemp = `${currentURL}/cherrytools/cherrypy/index.php?file=${encodeURIComponent(filename)}`;*/

            // Construye la URL usando la variable global, que es la fuente confiable del nombre del archivo.
            const urlToShare = `${window.location.origin}/cherrytools/cherrypy/index.php?file=${encodeURIComponent(currentFilename)}`;


            navigator.clipboard.writeText(urlToShare)
                    .then(() => {
                        alert(`\nOk! . . . \nURL copied to your clipboard. \n\nYou can share it now as: \n${urlToShare}`);
                    })
                    .catch(err => {
                        console.error('Error copying to clipboard:', err);
                        alert('\nOops! . . . \nFailed to copy URL.');
                    });
            }

        window.onload = function () {
            const urlParams = new URLSearchParams(window.location.search);
            const filenameFromUrl = urlParams.get('file');

            if (filenameFromUrl) {
                // Usamos get_code.php para cargar el archivo de forma segura
                fetch(`get_code.php?file=${encodeURIComponent(filenameFromUrl)}`)
                    .then(response => {
                        if (response.ok) {
                            return response.text(); // Get the code as text
                        } else {
                            throw new Error('File not found.');
                        }
                    })
                    .then(code => {
                        editor.setValue(code); // Load the code into the editor
                        replayData = [];
                        // --- LÓGICA AÑADIDA PARA RELLENAR LOS CAMPOS ---
                        // 1. Limpiamos la extensión .py del nombre del archivo
                        const cleanFilename = filenameFromUrl.replace('.py', '');
                        // 2. Dividimos el nombre del archivo en sus 3 partes
                        const parts = cleanFilename.split('_');

                        // 3. Verificamos que el nombre del archivo tenga el formato esperado
                        if (parts.length >= 3) {
                            const course = parts[0];
                            const studentNameFromFile = parts[1]; // Obtenemos el nombre del estudiante del archivo
                            const exerciseName = parts[2];

                            // 4. Asignamos los valores a los campos del formulario
                            document.getElementById('course-selector').value = course;
                            document.getElementById('exercise-name').value = exerciseName;

                            // --- ¡LÓGICA CONDICIONAL AÑADIDA! ---
                            // Solo si el usuario es el docente, actualizamos el campo con el nombre del estudiante del archivo.
                            // Si un estudiante abre su propio archivo, su nombre (de la sesión) se mantiene intacto.
                            if (IS_TEACHER) {
                                document.getElementById('student-name').value = studentNameFromFile.replace(/-/g, ' ');
                            }

                        }
                        // --- FIN DE LA LÓGICA AÑADIDA ---


                        // --- LÓGICA AÑADIDA ---
                        currentFilename = filenameFromUrl; // Guardamos el nombre válido
                        document.getElementById('download-button').disabled = false; // Habilitamos el botón
                        document.getElementById('share-button').disabled = false; // Habilitamos el botón
                        isCodeSaved = true; // <-- Valida que el código ha sido guardado.
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('\nOops! . . . \nError loading code. There is no code with this file name. \n\nPlease check the file name.');
                    });
            }
        };

        function newSession() {
            // Show a confirmation dialog
            const userConfirmed = confirm("\nAlert! . . . \nWe are about to DELETE everything and start a NEW code. \nMake sure to 'SAVE' your work before continuing . . . \n\nDo you want to proceed?");

            if (userConfirmed) {
                // Clear the code editor
                editor.setValue(''); // Clear the CodeMirror editor
                replayData = [];
                // Clear the output and turtle canvas
                clearOutput();

                // Oculta el contenedor del input si está visible.
                const inputContainer = document.getElementById('input-container');
                if (inputContainer) {
                    inputContainer.style.display = 'none';
                }

                // Redirigir a la página principal sin parámetros
                const baseUrl = `${window.location.origin}/cherrytools/cherrypy/index.php?new_session=true`;
                window.location.href = baseUrl; // Asegúrate de que no haya parámetros en la URL
            }
        }

        /*function shareURL() {
            const code = editor.getValue(); // Get the code from the editor
            const studentName = document.getElementById("student-name").value || "UnnamedStudent";
            const courseName = document.getElementById("course-selector").value || "UnnamedCourse";
            const exerciseName = document.getElementById("exercise-name").value || "UnnamedExercise";
            const uniqueCode = Date.now().toString(); // Generate a unique code based on the current timestamp

            const filename = `${courseName}_${studentName}_${exerciseName}_${uniqueCode}.py`;

            fetch('/save_code', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ code: code })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.url) {
                        alert(`Code shared! Access it at: ${data.url}`);
                    } else {
                        alert('Error sharing code: ' + data.error);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error sharing code.');
                });
        }*/

        // You may need to implement additional logic to actually stop the turtle graphics

        /*const toggleButton = document.getElementById('theme-toggle');
        const body = document.body;

        toggleButton.addEventListener('click', () => {
            body.classList.toggle('dark-mode');
            body.classList.toggle('light-mode');
        });

        // Set initial theme
        body.classList.add('dark-mode');*/

        // Función que redirige a una URL específica
        function redirectColab() {
            const url2 = "https://drive.google.com/drive/folders/17C2Ru_YMrasVnQOpogNbKwZGkP4bPckK?usp=drive_link";
            window.open(url2, '_blank');
        }

        /*function redirectColab() {
            const code = editor.getValue();
            const colabUrl = 'https://colab.research.google.com/notebook#create=true&source=github';
            const notebookContent = {
                cells: [
                    {
                        cell_type: 'code',
                        source: code.split('\n'),
                        metadata: {},
                        outputs: [],
                        execution_count: null
                    }
                ],
                metadata: {},
                nbformat: 4,
                nbformat_minor: 2
            };

            const blob = new Blob([JSON.stringify(notebookContent)], { type: 'application/json' });
            const url = URL.createObjectURL(blob);
            window.open(`${colabUrl}&url=${url}`, '_blank');
        }*/

        // --- INICIA EL CÓDIGO CORREGIDO PARA LA VENTANA MODAL "MIS ARCHIVOS" ---
        // Espera a que todo el HTML de la página esté cargado antes de ejecutar el código.
        document.addEventListener('DOMContentLoaded', (event) => {

            // Obtener los elementos de la modal (ahora se hace de forma segura)
            const modal = document.getElementById('filesModal');
            const myFilesBtn = document.getElementById('my-files-button');

            // Buscamos el botón de cierre específico que está DENTRO de nuestra modal.
            const closeBtn = modal.querySelector('.close-button');
            const fileListContainer = document.getElementById('fileListContainer');

            // Si algún elemento no se encuentra, detenemos para evitar errores.
            if (!modal || !myFilesBtn || !closeBtn || !fileListContainer) {
                console.error('The modal elements could not be found. \n\nCheck the IDs in the HTML.');
                return;
            }

            // Función para abrir la modal y buscar los archivos
            myFilesBtn.onclick = function() {
                // Mostrar un mensaje de "Cargando..."
                fileListContainer.innerHTML = '<p>Searching for files...</p>';
                modal.style.display = 'block';

                // Llamada al script PHP (sin parámetros, usa la sesión)
                fetch(`list_files.php`)
                    .then(response => response.json())
                    .then(files => {
                        fileListContainer.innerHTML = ''; // Limpiar el contenedor
                        if (files.error) {
                            fileListContainer.innerHTML = `<p>Error: ${files.error}</p>`;
                        } else if (files.length === 0) {
                            fileListContainer.innerHTML = '<p>No files were found for this student.</p>';
                        } else {
                            const ul = document.createElement('ul');
                            files.forEach(fileInfo => {
                                const parts = fileInfo.filename.split('_');
                                const exerciseName = parts.length > 2 ? parts[2].replace('.py', '') : fileInfo.filename;

                                const li = document.createElement('li');

                                // Creamos el enlace
                                const a = document.createElement('a');
                                a.href = `index.php?file=${encodeURIComponent(fileInfo.filename)}`;
                                a.textContent = exerciseName;

                                // --- INICIO DE LA MODIFICACIÓN ---
                                a.addEventListener('click', function(e) {
                                    e.preventDefault(); // Prevenimos cualquier comportamiento del enlace

                                    const codeUrl = `get_file_content.php?filename=${encodeURIComponent(fileInfo.filename)}`;
                                    const replayUrl = `get_replay_data.php?filename=${encodeURIComponent(fileInfo.filename.replace('.py', '.replay.json'))}`;

                                    // Hacemos las dos peticiones al mismo tiempo
                                    Promise.all([
                                        fetch(codeUrl).then(res => res.json()),
                                        fetch(replayUrl).then(res => res.json())
                                    ])
                                        .then(([codeData, replayHistory]) => {
                                            // Cargar el código en el editor
                                            editor.setValue(codeData.content || '');

                                            // ¡LÓGICA DE CONCATENACIÓN!
                                            // Cargar el historial existente o iniciar uno nuevo
                                            replayData = Array.isArray(replayHistory) ? replayHistory : [];
                                            console.log(`Loaded ${replayData.length} previous replay snapshots.`);

                                            // Rellenar los campos del formulario
                                            const parts = fileInfo.filename.replace('.py', '').split('_');
                                            if (parts.length >= 3) {
                                                document.getElementById('course-selector').value = parts[0];
                                                document.getElementById('exercise-name').value = parts.slice(2).join('_');
                                            }
                                            modal.style.display = 'none'; // Cierra la modal
                                        })
                                        .catch(error => {
                                            console.error('Error loading file and/or replay:', error);
                                            modal.style.display = 'none';
                                            alert('An error occurred while loading the file.');
                                        });
                                });
                                // --- FIN DE LA MODIFICACIÓN ---

                                // Creamos un span para la fecha
                                const dateSpan = document.createElement('span');
                                dateSpan.className = 'file-date'; // Le damos una clase para darle estilo
                                dateSpan.textContent = fileInfo.date;

                                // Añadimos el enlace y la fecha al elemento de la lista
                                li.appendChild(a);
                                li.appendChild(dateSpan);
                                ul.appendChild(li);
                            });
                            fileListContainer.appendChild(ul);
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching files:', error);
                        fileListContainer.innerHTML = '<p>An error occurred while searching for the files.</p>';
                    });
            }

            // Función para cerrar la modal al hacer clic en la 'X'
            closeBtn.onclick = function() {
                modal.style.display = 'none';
            }

            // Función para cerrar la modal al hacer clic fuera de ella
            window.onclick = function(event) {
                if (event.target == modal) {
                    modal.style.display = 'none';
                }
            }
        });
        // --- TERMINA EL CÓDIGO PARA LA VENTANA MODAL "MIS ARCHIVOS" ---

        // --- CÓDIGO PARA LA FUNCIONALIDAD DE LA VENTANA TURTLE ---
        // Espera a que la página cargue para añadir los eventos de forma segura
        document.addEventListener('DOMContentLoaded', (event) => {
            const turtleModal = document.getElementById("turtleModal");
            const closeButton = document.getElementById('closeTurtleModal');

            if (turtleModal && closeButton) {
                // Hacemos que la ventana sea arrastrable
                dragElement(turtleModal);
                // Añadimos el evento para el botón de cerrar
                closeButton.onclick = function() {
                    turtleModal.style.display = 'none';
                };
            }
        });

        function dragElement(elmnt) {
            var pos1 = 0, pos2 = 0, pos3 = 0, pos4 = 0;
            const header = document.getElementById(elmnt.id + "Header");

            if (header) {
                // Arrastrar desde la cabecera
                header.onmousedown = dragMouseDown;
            } else {
                // Arrastrar desde cualquier parte
                elmnt.onmousedown = dragMouseDown;
            }

            function dragMouseDown(e) {
                e = e || window.event;
                e.preventDefault();
                pos3 = e.clientX;
                pos4 = e.clientY;
                document.onmouseup = closeDragElement;
                document.onmousemove = elementDrag;
            }

            function elementDrag(e) {
                e = e || window.event;
                e.preventDefault();
                pos1 = pos3 - e.clientX;
                pos2 = pos4 - e.clientY;
                pos3 = e.clientX;
                pos4 = e.clientY;
                elmnt.style.top = (elmnt.offsetTop - pos2) + "px";
                elmnt.style.left = (elmnt.offsetLeft - pos1) + "px";
            }

            function closeDragElement() {
                document.onmouseup = null;
                document.onmousemove = null;
            }
        }
        // --- TERMINA EL CÓDIGO PARA LA VENTANA MODAL "TURTLE" ---

        /*// --- CÓDIGO PARA LA VENTANA MODAL DEL DOCENTE (VERSIÓN DESPLEGABLE) ---
        document.addEventListener('DOMContentLoaded', (event) => {
            const teacherButton = document.getElementById('teacher-dashboard-button');
            if (!teacherButton) return;

            const modal = document.getElementById('teacherFilesModal');
            const closeBtn = modal.querySelector('.close-button');
            const fileListContainer = document.getElementById('teacherFileListContainer');

            teacherButton.onclick = function() {
                fileListContainer.innerHTML = '<p>Loading all student files...</p>';
                modal.style.display = 'block';

                fetch('list_all_files.php')
                    .then(response => response.json())
                    .then(data => {
                        fileListContainer.innerHTML = '';
                        if (data.error) {
                            fileListContainer.innerHTML = `<p>Error: ${data.error}</p>`;
                            return;
                        }

                        // --- INICIO DE LA NUEVA LÓGICA DESPLEGABLE ---
                        for (const studentName in data) {
                            // 1. Crea el encabezado clicable para el estudiante
                            const studentHeader = document.createElement('div');
                            studentHeader.className = 'student-toggle';
                            studentHeader.textContent = studentName.replace(/-/g, ' ');
                            fileListContainer.appendChild(studentHeader);

                            // 2. Crea la lista de archivos (oculta por defecto)
                            const ul = document.createElement('ul');
                            ul.className = 'student-file-list'; // Le damos la clase para que esté oculta

                            data[studentName].forEach(fileInfo => {
                                const exerciseName = fileInfo.filename.split('_')[2]?.replace('.py', '') || fileInfo.filename;
                                const li = document.createElement('li');
                                const a = document.createElement('a');
                                a.href = `index.php?file=${encodeURIComponent(fileInfo.filename)}`;
                                a.textContent = exerciseName;
                                const dateSpan = document.createElement('span');
                                dateSpan.className = 'file-date';
                                dateSpan.textContent = fileInfo.date;
                                li.appendChild(a);
                                li.appendChild(dateSpan);
                                ul.appendChild(li);
                            });
                            fileListContainer.appendChild(ul);

                            // 3. Añade el evento de clic al encabezado
                            studentHeader.addEventListener('click', function() {
                                const fileList = this.nextElementSibling; // La lista <ul> es el siguiente elemento

                                // Si la lista ya está visible, la ocultamos
                                if (fileList.style.display === 'block') {
                                    fileList.style.display = 'none';
                                } else {
                                    // Si no, ocultamos todas las demás listas antes de mostrar esta
                                    document.querySelectorAll('.student-file-list').forEach(list => {
                                        list.style.display = 'none';
                                    });
                                    fileList.style.display = 'block';
                                }
                            });
                        }
                        // --- FIN DE LA NUEVA LÓGICA DESPLEGABLE ---
                    })
                    .catch(error => {
                        console.error('Error fetching student files:', error);
                        fileListContainer.innerHTML = '<p>An error occurred while fetching files.</p>';
                    });
            }

            closeBtn.onclick = function() { modal.style.display = 'none'; }
            window.onclick = function(event) { if (event.target == modal) modal.style.display = 'none'; }
        });
        // --- TERMINA EL CÓDIGO PARA LA VENTANA MODAL DEL DOCENTE ---
        */

        // --- CÓDIGO CORREGIDO PARA LA VENTANA MODAL DEL DOCENTE ---
        document.addEventListener('DOMContentLoaded', (event) => {
            const teacherButton = document.getElementById('teacher-dashboard-button');
            if (!teacherButton) return;

            const modal = document.getElementById('teacherFilesModal');
            const closeBtn = modal.querySelector('.close-button');
            const fileListContainer = document.getElementById('teacherFileListContainer');

            teacherButton.onclick = function() {
                fileListContainer.innerHTML = '<p>Loading all student files...</p>';
                modal.style.display = 'block';

                fetch('list_all_files.php')
                    .then(response => response.json())
                    .then(data => {
                        fileListContainer.innerHTML = '';
                        if (data.error) {
                            fileListContainer.innerHTML = `<p>Error: ${data.error}</p>`;
                            return;
                        }

                        // Nivel 1: Iterar sobre los Cursos
                        for (const courseName in data) {
                            const courseHeader = document.createElement('div');
                            courseHeader.className = 'course-toggle';
                            courseHeader.textContent = `Curso: ${courseName}`;
                            fileListContainer.appendChild(courseHeader);

                            const studentContainer = document.createElement('div');
                            studentContainer.className = 'student-list-container';
                            fileListContainer.appendChild(studentContainer);

                            // Nivel 2: Iterar sobre los Estudiantes dentro del curso
                            for (const studentName in data[courseName]) {
                                const studentHeader = document.createElement('div');
                                studentHeader.className = 'student-toggle';
                                studentHeader.textContent = studentName.replace(/-/g, ' ');
                                studentContainer.appendChild(studentHeader);

                                // Nivel 3: Crea la lista de archivos (oculta)
                                const ul = document.createElement('ul');
                                ul.className = 'student-file-list';
                                data[courseName][studentName].forEach(fileInfo => {
                                    const exerciseName = fileInfo.filename.split('_').slice(2).join('_').replace('.py', '') || fileInfo.filename;
                                    const li = document.createElement('li');
                                    const a = document.createElement('a');
                                    a.href = '#'; // Usamos # para que sea un enlace válido pero no recargue
                                    a.textContent = exerciseName;

                                    /*a.addEventListener('click', function(e) {
                                        e.preventDefault(); // Evita cualquier comportamiento por defecto del enlace

                                        // --- LÍNEA CORREGIDA ---
                                        // Ahora usamos 'filename' que sí existe en tu data.
                                        fetch(`get_file_content.php?filename=${encodeURIComponent(fileInfo.filename)}`)
                                            .then(response => response.json())
                                            .then(data => {
                                                if (data.error) {
                                                    alert('Error: ' + data.error);
                                                } else {
                                                    editor.setValue(data.content);
                                                    replayData = []; // Reinicia el replay

                                                    // Rellenar los campos del formulario
                                                    document.getElementById('course-selector').value = courseName;
                                                    document.getElementById('student-name').value = studentName.replace(/-/g, ' ');
                                                    document.getElementById('exercise-name').value = exerciseName;

                                                    // Muestra el botón de REPLAY
                                                    document.getElementById('replay-button').style.display = 'inline-block';

                                                    modal.style.display = 'none'; // Cierra la modal
                                                }
                                            })
                                            .catch(error => console.error('Error loading student file:', error));
                                    });*/

                                    // --- INICIO DE LA MODIFICACIÓN ---
                                    a.addEventListener('click', function(e) {
                                        e.preventDefault();

                                        const codeUrl = `get_file_content.php?filename=${encodeURIComponent(fileInfo.filename)}`;
                                        const replayUrl = `get_replay_data.php?filename=${encodeURIComponent(fileInfo.filename.replace('.py', '.replay.json'))}`;

                                        Promise.all([
                                            fetch(codeUrl).then(res => res.json()),
                                            fetch(replayUrl).then(res => res.json())
                                        ])
                                            .then(([codeData, replayHistory]) => {
                                                editor.setValue(codeData.content || '');

                                                // ¡LÓGICA DE CONCATENACIÓN!
                                                replayData = Array.isArray(replayHistory) ? replayHistory : [];
                                                console.log(`Loaded ${replayData.length} previous replay snapshots.`);

                                                document.getElementById('course-selector').value = courseName;
                                                document.getElementById('student-name').value = studentName.replace(/-/g, ' ');
                                                document.getElementById('exercise-name').value = exerciseName;

                                                document.getElementById('replay-button').style.display = 'inline-block';
                                                modal.style.display = 'none';
                                            })
                                            .catch(error => {
                                                console.error('Error loading student file/replay:', error);
                                                modal.style.display = 'none';
                                                alert('An error occurred while loading the file.');
                                            });
                                    });
                                    // --- FIN DE LA MODIFICACIÓN ---

                                    const dateSpan = document.createElement('span');
                                    dateSpan.className = 'file-date';
                                    dateSpan.textContent = fileInfo.date;
                                    li.appendChild(a);
                                    li.appendChild(dateSpan);
                                    ul.appendChild(li);
                                });
                                studentContainer.appendChild(ul);

                                studentHeader.addEventListener('click', function(e) {
                                    e.stopPropagation(); // Evita que el clic se propague al curso
                                    const fileList = this.nextElementSibling;
                                    if (fileList.style.display === 'block') {
                                        fileList.style.display = 'none';
                                    } else {
                                        fileList.style.display = 'block';
                                    }
                                });
                            }

                            courseHeader.addEventListener('click', function() {
                                const studentCont = this.nextElementSibling;
                                if (studentCont.style.display === 'block') {
                                    studentCont.style.display = 'none';
                                } else {
                                    document.querySelectorAll('.student-list-container').forEach(c => c.style.display = 'none');
                                    studentCont.style.display = 'block';
                                }
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching student files:', error);
                        fileListContainer.innerHTML = '<p>An error occurred while fetching files.</p>';
                    });
            }

            closeBtn.onclick = function() { modal.style.display = 'none'; }
            window.onclick = function(event) { if (event.target == modal) modal.style.display = 'none'; }
        });

        // --- LÓGICA PARA EL DIVISOR DESLIZABLE (VERSIÓN DEFINITIVA) ---
        document.addEventListener('DOMContentLoaded', function () {
            const dragBar = document.getElementById('drag-bar');
            const leftPanel = document.getElementById('editor-panel');
            const container = document.querySelector('.resizable-container');

            let isResizing = false;

            dragBar.addEventListener('mousedown', function (e) {
                e.preventDefault();
                isResizing = true;
                document.addEventListener('mousemove', handleMouseMove);
                document.addEventListener('mouseup', stopResize);
            });

            function handleMouseMove(e) {
                if (!isResizing) return;
                const containerRect = container.getBoundingClientRect();
                let newLeftWidth = e.clientX - containerRect.left;

                const minWidth = 150; // Ancho mínimo en píxeles
                const maxWidth = container.clientWidth - minWidth;

                if (newLeftWidth < minWidth) newLeftWidth = minWidth;
                if (newLeftWidth > maxWidth) newLeftWidth = maxWidth;

                // Ajustamos el ancho del panel izquierdo en porcentaje
                leftPanel.style.width = (newLeftWidth / container.clientWidth) * 100 + '%';
            }

            function stopResize() {
                isResizing = false;
                document.removeEventListener('mousemove', handleMouseMove);
                document.removeEventListener('mouseup', stopResize);
            }
        });
    </script>

    <?php if (isset($_SESSION['user']) && strtolower($_SESSION['user']) == 'smartinezm@gimnasioloscerezos.edu.co'): ?>
    <script>
        // --- INICIO DE LA LÓGICA DE REPLAY ---
        document.addEventListener('DOMContentLoaded', function() {
            const replayButton = document.getElementById('replay-button');
            // Si el botón no existe por alguna razón, no continuamos
            if (!replayButton) return;

            const replayModal = document.getElementById('replayModal');
            const closeReplayModal = document.getElementById('closeReplayModal');

            let replayEditor = null;
            let replaySnapshots = [];
            let playerInterval = null;
            let currentSnapshotIndex = 0;

            // Inicializar el editor de replay la primera vez que se abre la modal
            function initializeReplayEditor() {
                if (!replayEditor) {
                    replayEditor = CodeMirror(document.getElementById('replay-editor-container'), {
                        mode: "python",
                        lineNumbers: true,
                        theme: "dracula",
                        lineWrapping: true,  // Enable line wrapping
                        indentUnit: 4,
                        tabSize: 4,
                        readOnly: true, // No se puede editar
                        scrollbarStyle: "simple"
                    });
                }
            }

            // Función para mostrar el replay
            replayButton.addEventListener('click', function() {
                const course = document.getElementById('course-selector').value;
                let student = document.getElementById('student-name').value;
                let exercise = document.getElementById('exercise-name').value;

                if (!course || !student || !exercise) {
                    alert('Cannot start REPLAY. \nCourse, Student or Exercise info is missing.');
                    return;
                }

                // Aseguramos que el nombre del archivo sea el correcto
                student = student.trim().replace(/\s+/g, '-');
                exercise = exercise.trim().replace(/\s+/g, '-');

                const replayFilename = `${course}_${student}_${exercise}.replay.json`;

                fetch(`get_replay_data.php?filename=${replayFilename}`)
                    .then(response => {
                        // 1. Verificamos si la respuesta del servidor es exitosa (ej. status 200 OK).
                        // Si el archivo no existe, el servidor devuelve un 404 y response.ok será 'false'.
                        if (!response.ok) {
                            // Si la respuesta no es exitosa, lanzamos un error para ser atrapado por el .catch()
                            throw new Error('REPLAY file not found on server.');
                        }
                        // 2. Si la respuesta es exitosa, procedemos a convertirla en JSON.
                        return response.json();
                    })
                    .then(data => {
                        // 3. Si llegamos aquí, tenemos los datos del replay.
                        // Verificamos que el replay no esté vacío.
                        if (!data || data.length === 0) {
                            throw new Error('REPLAY file is empty or invalid.');
                        }

                        // 4. Si todo está bien, preparamos y mostramos la ventana modal.
                        replaySnapshots = data;
                        initializeReplayEditor();
                        setupPlayer();
                        replayModal.style.display = 'block';
                    })
                    .catch(error => {
                        // Si en cualquier punto anterior se lanzó un error, caerá aquí.
                        console.error('Error loading replay file:', error.message);
                        // Usamos la alerta nativa para garantizar que el mensaje siempre se muestre.
                        alert('Could not load the REPLAY for this file. \nIt may not exist or is empty.');
                    });
            });

            // Controles del reproductor
            const playPauseBtn = document.getElementById('replay-play-pause-btn');
            const resetBtn = document.getElementById('replay-reset-btn');
            const slider = document.getElementById('replay-slider');
            const timestampEl = document.getElementById('replay-timestamp');

            function setupPlayer() {
                resetPlayer();
                slider.max = replaySnapshots.length - 1;
                if (replaySnapshots.length > 0) {
                    replayEditor.setValue(replaySnapshots[0].code);
                }
            }

            function play() {
                if (playerInterval) return; // Ya está reproduciendo
                playPauseBtn.innerHTML = '&#9208;'; // Pausa
                playerInterval = setInterval(() => {
                    currentSnapshotIndex++;
                    if (currentSnapshotIndex >= replaySnapshots.length) {
                        pause();
                    } else {
                        updatePlayerState(currentSnapshotIndex);
                    }
                }, 150); // Velocidad de reproducción (150ms)
            }

            function pause() {
                clearInterval(playerInterval);
                playerInterval = null;
                playPauseBtn.innerHTML = '&#9658;'; // Play
            }

            function resetPlayer() {
                pause();
                currentSnapshotIndex = 0;
                updatePlayerState(0);
            }

            function updatePlayerState(index) {
                if (!replaySnapshots[index]) return;
                currentSnapshotIndex = index;
                replayEditor.setValue(replaySnapshots[index].code);
                slider.value = index;

                // Esto hace que el editor baje automáticamente hasta la última línea visible.
                replayEditor.scrollTo(null, replayEditor.getScrollInfo().height);

                // Actualizar el timestamp
                const startTime = replaySnapshots[0].time;
                const currentTime = replaySnapshots[index].time;
                const elapsedTime = new Date(currentTime - startTime);
                const minutes = String(elapsedTime.getUTCMinutes()).padStart(2, '0');
                const seconds = String(elapsedTime.getUTCSeconds()).padStart(2, '0');
                timestampEl.textContent = `${minutes}:${seconds}`;
            }

            playPauseBtn.addEventListener('click', () => {
                if (playerInterval) {
                    pause();
                } else {
                    play();
                }
            });

            resetBtn.addEventListener('click', resetPlayer);

            slider.addEventListener('input', () => {
                pause();
                updatePlayerState(parseInt(slider.value, 10));
            });

            closeReplayModal.onclick = function() {
                pause();
                replayModal.style.display = "none";
            }
        });
    </script>
    <?php endif; ?>

    <script>
        // Finalmente, modifica la función `loadStudentFile` para mostrar el botón de REPLAY
        function loadStudentFile(filePath, exerciseName) {
            fetch(`get_file_content.php?filepath=${encodeURIComponent(filePath)}`)
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        alert('Error: ' + data.error);
                    } else {
                        editor.setValue(data.content);
                        replayData = [];
                        document.getElementById('exercise-name').value = exerciseName;
                        document.getElementById('teacherFilesModal').style.display = 'none';

                        // --- AÑADE ESTA LÍNEA ---
                        document.getElementById('replay-button').style.display = 'inline-block';
                    }
                })
                .catch(error => console.error('Error loading student file:', error));
        }
        // --- FIN DE LA LÓGICA DE REPLAY ---

        // --- INICIO: CÓDIGO PARA CARGAR HISTORIAL DE REPLAY AL RECARGAR PÁGINA ---
        document.addEventListener('DOMContentLoaded', function() {
            // 1. Usamos URLSearchParams para leer los parámetros de la URL de forma segura.
            const urlParams = new URLSearchParams(window.location.search);
            const fileToLoad = urlParams.get('file');

            // 2. Si hay un parámetro 'file' en la URL, significa que se cargó un archivo.
            if (fileToLoad) {
                // 3. Construimos el nombre del archivo de replay correspondiente.
                const replayFilename = fileToLoad.replace('.py', '.replay.json');

                // 4. Hacemos una petición al servidor para obtener el historial previo.
                fetch(`get_replay_data.php?filename=${replayFilename}`)
                    .then(response => response.json())
                    .then(historyData => {
                        // 5. Cargamos el historial en nuestra variable 'replayData'.
                        // Si no hay historial, se inicia como un array vacío.
                        replayData = Array.isArray(historyData) ? historyData : [];
                        console.log(`Successfully loaded ${replayData.length} previous replay snapshots for this file.`);
                    })
                    .catch(error => {
                        console.error('Could not load previous replay history:', error);
                        // Si hay un error, simplemente empezamos con una grabación vacía.
                        replayData = [];
                    });
            }
        });
        // --- FIN: CÓDIGO PARA CARGAR HISTORIAL DE REPLAY ---

    </script>

    <div id="filesModal" class="modal">
        <div class="modal-content">
            <span class="close-button">&times;</span>
            <h2>My files</h2>
            <div id="fileListContainer">
            </div>
        </div>
    </div>

    <div id="teacherFilesModal" class="modal">
        <div class="modal-content">
            <span class="close-button">&times;</span>
            <h2>All Student Files</h2>
            <div id="teacherFileListContainer"></div>
        </div>
    </div>

    <div id="replayModal" class="modal">
        <div class="replay-modal-content">
            <div class="replay-header">
                <h2>Code Replay</h2>
                <span id="closeReplayModal" class="close-button">&times;</span>
            </div>
            <div id="replay-editor-container"></div>
            <div class="replay-controls">
                <button id="replay-reset-btn">&#9194;</button> <button id="replay-play-pause-btn">&#9658;</button> <input type="range" id="replay-slider" min="0" value="0" class="slider">
                <span id="replay-timestamp">00:00</span>
            </div>
        </div>
    </div>

</body>
</html>