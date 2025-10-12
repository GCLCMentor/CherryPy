<?php
/**
 * @proyecto    CherryPy (parte de la suite CherryTools)
 *    Un entorno de desarrollo (IDE) de Python que funciona en el navegador, impulsado por Skulpt.
 *    La implementación de Python se ejecuta directamente en un navegador web, utilizando JavaScript.
 *    Permite que los estudiantes escriban y ejecuten código Python en el lado del cliente, sin necesidad de plugins, preprocesamiento o un servidor.
 *    El código Python se compila a JavaScript, lo que permite que se ejecute de forma instantánea en cualquier página web.
 * @archivo    index.php
 * @autor    Santos Martínez M. / Docente de Pensamiento Computacional
 * @creación    30-Sep-2024 · Última actualización: 12-Oct-2025.
 * @licencias
 *    - Skulpt (MIT License) — https://github.com/skulpt/skulpt/blob/master/LICENSE
 *    - CodeMirror (MIT License) — https://codemirror.net/LICENSE
 * @version    1.3.7
 * @tecnologías    Skulpt, CodeMirror.
 * @descripción    Este es el archivo principal del editor de código CherryPy.
 *    Maneja la interfaz de usuario, la inicialización del editor,
 *    la ejecución de código y la gestión de archivos tanto para
 *    estudiantes como para el docente.
 */

include '../auth_check.php';

$userName = isset($_SESSION['name']) ? $_SESSION['name'] : 'Guest';
$isTeacher = isset($_SESSION['user']) && strtolower($_SESSION['user']) === 'smartinezm@gimnasioloscerezos.edu.co';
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
    <link rel="stylesheet" href="theme/dracula.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/addon/fold/foldgutter.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/addon/dialog/dialog.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/codemirror.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/mode/python/python.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/split.js/1.6.0/split.min.js"></script>
    <script src="js/skulpt.min.js"></script>
    <script src="js/skulpt-stdlib.js"></script>
    <script src="js/simplescrollbars.js"></script>
    <script src="https://apis.google.com/js/api.js" async defer></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/addon/edit/closebrackets.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/addon/comment/comment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/addon/scroll/simplescrollbars.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/addon/fold/foldcode.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/addon/fold/foldgutter.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/addon/fold/brace-fold.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/addon/fold/indent-fold.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/addon/search/search.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/addon/search/searchcursor.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/addon/search/jump-to-line.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/addon/dialog/dialog.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.5/addon/selection/active-line.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/codemirror-addon-indent-guide@1.0.1/dist/indent-guide.min.js"></script>
</head>

<body>
<div class="main-container">
    <div class="container-fluid">
        <div class="row gx-1 justify-content-center">
            <div class="col-md-6" style="flex:1; flex-direction:column; display:flex; justify-content:flex-end; padding-right:20px">
                <h2 style="font-family:Lato, Helvetica Neue, Helvetica, Arial, sans-serif; font-weight: bolder; flex:1; flex-direction:row; display:flex; justify-content:flex-start; padding:0 0 0 20px; margin:5px 0 0 0">
                    <span style="color: #FFFF; font-weight: lighter;"><span style="color: #f00">Cherry</span>py</span>
                </h2>
                <h5 style="font-family:Lato, Helvetica Neue, Helvetica, Arial, sans-serif; font-weight:lighter; flex:1; flex-direction:row; display:flex; justify-content:flex-start; padding:0 0 0 20px; margin:5px 0 10px 0; color: white">
                    Python that runs in your browser!
                </h5>
            </div>
            <div class="col-md-6" style="flex:1; flex-direction:row; display:flex; justify-content:flex-end; padding-right:20px; align-content: flex-end; flex-wrap: wrap;"></div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="col-md-12">
            <div class="row gx-1 justify-content-end">
                <div class="col-md-2" style="flex:1; flex-direction:row; display:flex; justify-content:flex-end; padding-right:20px"></div>
                <div class="col-md-3" style="flex:1; flex-direction:row; display:flex; justify-content:flex-end; padding-right:20px"></div>
                <div class="col-md-7" style="flex:2; flex-direction:row; display:flex; justify-content:flex-end; padding-right:20px; height:40px">
                    <button style="margin-left:10px; font-size: smaller; height:34px" type="button" class="run" onclick="runCode()">
                        <span style="font-size:19px;">&#11208;</span> Run Code
                    </button>
                    <button style="margin-left:10px; font-size: small; height:34px" type="button" class="clear" onclick="clearOutput()">
                        <span style="font-size:19px;">&#8635;</span> Clear
                    </button>
                    <button style="margin-left:10px; font-size: small; height:34px" type="button" class="new" onclick="newSession()">
                        <span style="font-size:19px;">&#11199;</span> New Code
                    </button>
                    <button id="my-files-button" style="font-size: small; margin-left:10px; height:34px; margin-bottom: 2px" type="button" class="my-files">
                        <span style="font-size:19px;">&#128193;</span> My Files
                    </button>
                    <?php if ($isTeacher): ?>
                        <button id="teacher-dashboard-button" style="font-size: small; margin-left:10px; height:34px; margin-bottom: 2px" type="button" class="my-files">
                            <span style="font-size:19px;">&#128270;</span> Teacher Panel
                        </button>
                        <button id="replay-button" style="font-size: small; margin-left:10px; height:34px; display: none;" type="button" class="replay">
                            <span style="font-size:15px;">&#9203;</span> REPLAY
                        </button>
                    <?php endif; ?>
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
                        <input type="text" id="user-input-field" placeholder="Type here and press Enter....">
                        <button style="font-size: 13px; margin-left:10px; height:35px; align-self:end; margin-bottom: 2px" type="button" id="submit-input-button">Enter</button>
                    </div>
                    <div id="drag"></div>
                </div>

                <div id="turtleModal" class="modal-turtle">
                    <div id="turtleModalHeader" class="modal-header">
                        <span class="header-title">&#128034; Turtle Graphics</span>
                        <span id="coords-display">(x,y)</span>
                        <div class="header-buttons">
                            <button id="grid-toggle-button" style="font-size: small; margin-left:10px; height:24px;" type="button" class="grid-button" title="Show/Hide Grid">Grid 📏</button>
                            <span id="closeTurtleModal" class="close-button">&times;</span>
                        </div>
                    </div>
                    <div class="modal-body">
                        <div id="canvas-stack" style="position: relative;">
                            <div id="turtle-canvas"></div>
                            <div id="grid-overlay" style="display: none;">
                                <div id="grid-pattern"></div>
                                <div class="grid-axis-x"></div>
                                <div class="grid-axis-y"></div>
                            </div>
                            <!-- Los spans FUERA del grid-overlay -->
                            <span id="label-y-max" class="axis-label">y:0</span>
                            <span id="label-y-min" class="axis-label">y:0</span>
                            <span id="label-x-max" class="axis-label">x:0</span>
                            <span id="label-x-min" class="axis-label">x:0</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row gx-1 justify-content-center">
            <div class="col-md-1" style="flex:1; flex-direction:row; display:flex; justify-content:flex-start; padding:20px 15px 0 20px">
                <img class="image" src="images/logo_cerezos_white.png" alt="Gimnasio Campestre Los Cerezos" width="55px" height="67px">
                <p style="font-family:Lato, Helvetica Neue, Helvetica, Arial, sans-serif; font-size: smaller; font-weight:lighter; flex:1; flex-direction:row; display:flex; justify-content:flex-start; padding:20px 0 0 20px; margin:10px 0 0 0; color: white">
                    Gimnasio Campestre Los Cerezos - 2024-2025<br>Powered by Mr. Santos M. - Coding Area Teacher
                </p>
                <div class="col-md-2" style="flex:1; flex-direction:row; display:flex; justify-content:flex-end; padding: 20px 0 0 20px"></div>
            </div>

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
                        <button style="margin-left:10px; font-size: smaller; height:34px" type="button" class="save" onclick="saveCode()">
                            <span style="font-size:19px;">&#9112;</span> Save
                        </button>
                        <button style="margin-left:10px; font-size: smaller; height:34px" id="download-button" type="button" class="download" onclick="downloadFile()">
                            <span style="font-size:19px;">&#8628;</span> Download .py
                        </button>
                        <button style="margin-left:10px; font-size: smaller; height:34px" id="share-button" type="button" class="share" onclick="shareURL()">
                            <span style="font-size:19px;">&#8644;</span> Share URL
                        </button>
                    </div>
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

<!-- Modals -->
<div id="filesModal" class="modal">
    <div class="modal-content">
        <span class="close-button">&times;</span>
        <h2>My files</h2>
        <div id="fileListContainer"></div>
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
            <button id="replay-reset-btn">&#9194;</button>
            <button id="replay-play-pause-btn">&#9658;</button>
            <input type="range" id="replay-slider" min="0" value="0" class="slider">
            <span id="replay-timestamp">00:00</span>
        </div>
    </div>
</div>

<script>
    // ====
    // GLOBAL VARIABLES
    // ====
    const IS_TEACHER = <?php echo $isTeacher ? 'true' : 'false'; ?>;
    const DEFAULT_CODE = `# Welcome! This sample code demonstrates a basic Turtle graphics drawing. Feel free to experiment with it or replace it with your own code to get started.

import turtle

# Print a welcome message
print("Welcome to CherryPy Web Code Editor!")

# Set up the screen
s = turtle.Screen()
s.setup(400,400)
s.bgcolor("#f8f8f8")

# Set up the turtle
t = turtle.Turtle()
t.speed(3)  # 1:slowest, 3:slow, 5:normal, 10:fast, 0:fastest

# Draw a square
for i in range(4):
\tt.forward(100)
\tt.left(90)

# Finish turtle graphics
turtle.done()
`;

    let currentFilename = null;
    let isCodeSaved = false;
    let isDragging = false;
    let isRunning = false;
    let shouldStop = false;
    let isGridVisible = false;
    let replayData = [];
    let editor = null;

    // ====
    // CODEMIRROR CONFIGURATION
    // ====
    function initializeEditor() {
        const keymap = {
            'Ctrl-7': 'toggleComment',
            'Ctrl-F': 'findPersistent',
            'Ctrl-H': 'replace',
            'Shift-Tab': 'indentLess',
            'Enter': function(cm) {
                const cursor = cm.getCursor();
                const line = cm.getLine(cursor.line);

                if (line.trim() === '') {
                    cm.replaceRange('\n', { line: cursor.line, ch: 0 }, cursor);
                    return;
                }

                if (cursor.ch === 0) {
                    cm.replaceRange('\n', { line: cursor.line, ch: 0 });
                    return;
                }

                return CodeMirror.Pass;
            }
        };

        if (IS_TEACHER) {
            keymap['Ctrl-M'] = function(cm) {
                const cursor = cm.getCursor();
                const teacherComment = '# 👨‍🏫💬 Teacher\'s comment: \n';
                cm.replaceRange(teacherComment, { line: cursor.line, ch: 0 });
            };
        }

        editor = CodeMirror(document.getElementById('code-editor'), {
            mode: 'python',
            lineNumbers: true,
            theme: 'dracula',
            lineWrapping: true,
            indentUnit: 4,
            tabSize: 4,
            scrollbarStyle: 'simple',
            inputStyle: 'textarea',
            cursorBlinkRate: 300,
            autocorrect: true,
            matchBrackets: true,
            closeBrackets: true,
            extraKeys: keymap,
            foldGutter: true,
            gutters: ['CodeMirror-linenumbers', 'CodeMirror-foldgutter'],
            indentGuide: { highlightActive: true },
            styleActiveLine: true,
            smartIndent: true
        });

        // Event listeners
        editor.on('change', function() {
            editor.scrollIntoView({line: editor.getCursor().line, ch: 0}, 50);
        });

        editor.on('change', function(instance, changeObj) {
            if (changeObj.origin !== 'setValue') {
                const snapshot = {
                    time: new Date().getTime(),
                    code: instance.getValue()
                };
                replayData.push(snapshot);
                isCodeSaved = false;
            }
        });

        // Load initial content
        const urlParams = new URLSearchParams(window.location.search);
        const isNewSession = urlParams.get('new_session');

        if (isNewSession === 'true') {
            editor.setValue('');
        } else {
            editor.setValue(DEFAULT_CODE);
        }
    }

    // ====
    // SKULPT FUNCTIONS
    // ====
    function outf(text) {
        const outputArea = document.getElementById('output');
        if (!outputArea) return;

        const formattedText = text
            .replace(/\\/g, '\\')
            .replace(/'/g, '&#39;')
            .replace(/"/g, '&quot;')
            .replace(/\n/g, '<br>')
            .replace(/\r/g, '')
            .replace(/\t/g, '&nbsp;&nbsp;&nbsp;&nbsp;')
            .replace(/\b/g, '')
            .replace(/ /g, '&nbsp;');
        outputArea.innerHTML += formattedText;
    }

    function builtinRead(x) {
        if (Sk.builtinFiles === undefined || Sk.builtinFiles['files'][x] === undefined) {
            throw 'Error reading file: \'' + x + '\'';
        }
        return Sk.builtinFiles['files'][x];
    }

    function runCode() {
        const prog = editor.getValue();
        const outputArea = document.getElementById('output');
        const turtleModal = document.getElementById('turtleModal');
        const turtleCanvas = document.getElementById('turtle-canvas');
        const inputContainer = document.getElementById('input-container');
        const inputField = document.getElementById('user-input-field');
        const submitButton = document.getElementById('submit-input-button');

        if (Sk.TurtleGraphics) Sk.TurtleGraphics.reset();
        outputArea.innerHTML = '';
        if (turtleCanvas) turtleCanvas.innerHTML = '';

        if (prog.includes('import turtle') || prog.includes('from turtle import')) {
            (Sk.TurtleGraphics || (Sk.TurtleGraphics = {})).target = 'turtle-canvas';
            turtleModal.style.display = 'block';
        } else {
            turtleModal.style.display = 'none';
        }

        Sk.pre = 'output';
        Sk.configure({
            output: outf,
            read: builtinRead,
            inputfun: function(prompt) {
                return new Promise((resolve, reject) => {
                    outputArea.innerHTML += prompt;
                    inputContainer.style.display = 'flex';
                    inputField.focus();

                    const submitHandler = () => {
                        const userInput = inputField.value;
                        outputArea.innerHTML += userInput + '<br>';
                        inputField.value = '';
                        inputContainer.style.display = 'none';
                        submitButton.removeEventListener('click', submitHandler);
                        inputField.removeEventListener('keydown', keydownHandler);
                        resolve(userInput);
                    };

                    const keydownHandler = (event) => {
                        if (event.key === 'Enter') {
                            event.preventDefault();
                            submitHandler();
                        }
                    };

                    submitButton.addEventListener('click', submitHandler);
                    inputField.addEventListener('keydown', keydownHandler);
                });
            },
            inputfunTakesPrompt: true
        });

        isRunning = true;
        shouldStop = false;

        const myPromise = Sk.misceval.asyncToPromise(() =>
            Sk.importMainWithBody('<stdin>', false, prog, true)
        );

        myPromise.then(
            (mod) => {
                console.log('Execution successful.');
                isRunning = false;
            },
            (err) => {
                const errorMessage = `Error: ${err.toString()}`;
                outputArea.innerHTML += `<span style="color: red;">${errorMessage}</span><br>`;
                isRunning = false;
            }
        );

        const checkStopCondition = setInterval(() => {
            if (shouldStop) {
                console.log('Execution stopped.');
                isRunning = false;
                clearInterval(checkStopCondition);
            }
        }, 100);
        refreshGridCoordinates();
    }

    function clearOutput() {
        const outputArea = document.getElementById('output');
        const turtleCanvas = document.getElementById('turtle-canvas');
        const gridOverlay = document.getElementById('grid-overlay');
        const turtleModal = document.getElementById('turtleModal');
        const editorPanel = document.getElementById('editor-panel');
        const gridButton = document.querySelector('.grid-button');
        const inputContainer = document.getElementById('input-container');

        if (outputArea) outputArea.innerHTML = '';
        if (turtleCanvas) turtleCanvas.innerHTML = '';
        if (editorPanel) editorPanel.style.width = '55%';
        if (turtleModal) turtleModal.style.display = 'none';
        if (inputContainer) inputContainer.style.display = 'none';

        if (gridOverlay) gridOverlay.style.display = 'none';
        if (gridButton) gridButton.classList.remove('active');
        isGridVisible = false;
        hideGridCoordinates();
        refreshGridCoordinates();
    }

    function stopExecution() {
        if (isRunning) {
            shouldStop = true;
            alert('Execution will stop after the current operation.');
        }
    }

    // ====
    // FILE MANAGEMENT FUNCTIONS
    // ====
    function cleanString(str) {
        return str
            .replace(/[ñáéíóúÁÉÍÓÚ]/g, char => {
                const replacements = {
                    'ñ': 'n', 'á': 'a', 'é': 'e', 'í': 'i', 'ó': 'o', 'ú': 'u',
                    'Á': 'A', 'É': 'E', 'Í': 'I', 'Ó': 'O', 'Ú': 'U'
                };
                return replacements[char] || char;
            })
            .replace(/\s+/g, '-')
            .replace(/[^a-zA-Z0-9-_]/g, '');
    }

    function saveCode() {
        const code = editor.getValue();
        const courseName = document.getElementById('course-selector').value;
        const studentName = document.getElementById('student-name').value;
        const exerciseName = document.getElementById('exercise-name').value;

        if (!courseName || courseName.trim() === '') {
            alert('\nOops! . . . \nThe \'Course\' field is required and cannot be empty.');
            return;
        }

        if (!exerciseName || exerciseName.trim() === '') {
            alert('\nOops! . . . \nThe \'Exercise\' field is required and cannot be empty or just spaces.');
            return;
        }

        const cleanStudentName = cleanString(studentName);
        const cleanCourseName = cleanString(courseName);
        const cleanExerciseName = cleanString(exerciseName);

        const filename = `${cleanCourseName}_${cleanStudentName}_${cleanExerciseName}.py`;
        const replayFilename = `${cleanCourseName}_${cleanStudentName}_${cleanExerciseName}.replay.json`;

        fetch('save_code.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ code: code, filename: filename })
        })
            .then(response => {
                console.log('Response status:', response.status);
                return response.json();
            })
            .then(data => {
                if (data.authUrl) {
                    window.location.href = data.authUrl;
                } else if (data.error) {
                    alert('\nOops! . . . \nError saving file on server: ' + data.error);
                } else {
                    alert(`\nOk! . . . \nFile saved on server successfully! \n\nNamed as: \n${filename}`);
                    currentFilename = filename;
                    document.getElementById('download-button').disabled = false;
                    document.getElementById('share-button').disabled = false;
                    isCodeSaved = true;

                    const newUrl = `${window.location.protocol}//${window.location.host}${window.location.pathname}?file=${encodeURIComponent(filename)}`;
                    window.history.pushState({ path: newUrl }, '', newUrl);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('\nOops! . . . \nError saving file at the server.');
            });

        if (replayData.length > 0) {
            fetch('save_replay.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `filename=${encodeURIComponent(replayFilename)}&data=${encodeURIComponent(JSON.stringify(replayData))}`
            })
                .then(response => response.text())
                .then(data => console.log('Replay save response:', data))
                .catch(error => console.error('Error saving .replay file:', error));
        }
        refreshGridCoordinates();
    }

    function downloadFile() {
        if (!currentFilename) {
            alert('\nOops! . . . \nYou must \'SAVE\' the file first before downloading.');
            return;
        }

        if (!isCodeSaved) {
            alert('\nOops! . . . \nChanges have been made to your code. \n\nYou must \'SAVE\' these changes on the server before downloading the file.');
            return;
        }

        const code = editor.getValue();
        const blob = new Blob([code], {type: 'text/python'});
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = currentFilename;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
    }

    function shareURL() {
        if (!currentFilename) {
            alert('\nOops! . . . \nYou must \'SAVE\' the file first before sharing.');
            return;
        }

        if (!isCodeSaved) {
            alert('\nOops! . . . \nChanges have been made to your code. \n\nYou must \'SAVE\' these changes on the server before share the file.');
            return;
        }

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

    function newSession() {
        updateGridCoordinates();
        const userConfirmed = confirm('\nAlert! . . . \nWe are about to DELETE everything and start a NEW code. \nMake sure to \'SAVE\' your work before continuing . . . \n\nDo you want to proceed?');

        if (userConfirmed) {
            editor.setValue('');
            replayData = [];
            clearOutput();

            const inputContainer = document.getElementById('input-container');
            if (inputContainer) {
                inputContainer.style.display = 'none';
            }

            const baseUrl = `${window.location.origin}/cherrytools/cherrypy/index.php?new_session=true`;
            window.location.href = baseUrl;
        }
        refreshGridCoordinates();
    }

    function redirectColab() {
        const url = 'https://drive.google.com/drive/folders/17C2Ru_YMrasVnQOpogNbKwZGkP4bPckK?usp=drive_link';
        window.open(url, '_blank');
    }

    // Función para ocultar las coordenadas del grid
    function hideGridCoordinates() {
        const lblYMax = document.getElementById('label-y-max');
        const lblYMin = document.getElementById('label-y-min');
        const lblXMax = document.getElementById('label-x-max');
        const lblXMin = document.getElementById('label-x-min');

        if (lblYMax) lblYMax.style.display = 'none';
        if (lblYMin) lblYMin.style.display = 'none';
        if (lblXMax) lblXMax.style.display = 'none';
        if (lblXMin) lblXMin.style.display = 'none';
    }

    // Función para actualizar y mostrar las coordenadas del grid
    function updateGridCoordinates() {
        const stack = document.getElementById('canvas-stack');
        const turtleCanvasContainer = document.getElementById('turtle-canvas');
        if (!stack || !turtleCanvasContainer) {
            console.log('updateGridCoordinates: stack or turtleCanvasContainer not found.');
            return;
        }

        const canvasEl = turtleCanvasContainer.querySelector('canvas');

        // Determinar dimensiones (prioriza el canvas real si existe, si no usa el contenedor)
        let width = 0, height = 0;
        if (canvasEl && canvasEl.width && canvasEl.height) {
            width = canvasEl.width;
            height = canvasEl.height;
            console.log(`updateGridCoordinates: Using canvas dimensions - Width: ${width}, Height: ${height}`);
        } else {
            // fallback: usar tamaño del contenedor (útil cuando aún no existe el canvas)
            width = Math.round(stack.clientWidth || stack.offsetWidth || 400);
            height = Math.round(stack.clientHeight || stack.offsetHeight || 400);
            console.log(`updateGridCoordinates: Using container dimensions (fallback) - Width: ${width}, Height: ${height}`);
        }

        const xLimit = Math.round(width / 2);
        const yLimit = Math.round(height / 2);
        console.log(`updateGridCoordinates: xLimit: ${xLimit}, yLimit: ${yLimit}`);

        const lblYMax = document.getElementById('label-y-max');
        const lblYMin = document.getElementById('label-y-min');
        const lblXMax = document.getElementById('label-x-max');
        const lblXMin = document.getElementById('label-x-min');

        if (lblYMax) {
            lblYMax.textContent = `y:${yLimit}`;
            lblYMax.style.display = 'block';
        }
        if (lblYMin) {
            lblYMin.textContent = `y:-${yLimit}`;
            lblYMin.style.display = 'block';
        }
        if (lblXMax) {
            lblXMax.textContent = `x:${xLimit}`;
            lblXMax.style.display = 'block';
        }
        if (lblXMin) {
            lblXMin.textContent = `x:-${xLimit}`;
            lblXMin.style.display = 'block';
        }

        // Asegurar que el overlay tenga el tamaño correcto
        const gridOverlay = document.getElementById('grid-overlay');
        if (gridOverlay) {
            gridOverlay.style.width = width + 'px';
            gridOverlay.style.height = height + 'px';
        }
    }

    function refreshGridCoordinates() {
        if (isGridVisible) {
            updateGridCoordinates();
        } else {
            hideGridCoordinates();
        }
    }

    // Código del botón grid
    const gridButton = document.querySelector('.grid-button');
    updateGridCoordinates();
    if (gridButton) {
        gridButton.addEventListener('click', function() {
            const gridOverlay = document.getElementById('grid-overlay');

            if (gridOverlay) {
                if (gridOverlay.style.display === 'none' || gridOverlay.style.display === '') {
                    gridOverlay.style.display = 'block';
                    this.classList.add('active');
                    isGridVisible = true;
                    updateGridCoordinates();
                } else {
                    gridOverlay.style.display = 'none';
                    this.classList.remove('active');
                    isGridVisible = false;
                    hideGridCoordinates();
                }
            }
        });
    }

    // ====
    // UTILITY FUNCTIONS
    // ====
    function resizeElements(width, height) {
        const turtleCanvas = document.getElementById('turtle-canvas');
        const gridOverlay = document.getElementById('grid-overlay');
        const stack = document.getElementById('canvas-stack');

        if (!turtleCanvas || !gridOverlay || !stack) return;

        stack.style.width = width + 'px';
        stack.style.height = height + 'px';

        const skulptCanvas = turtleCanvas.querySelector('canvas');
        if (skulptCanvas) {
            skulptCanvas.width = width;
            skulptCanvas.height = height;
        }

        gridOverlay.style.width = width + 'px';
        gridOverlay.style.height = height + 'px';

        // Actualizar las coordenadas del grid si está visible
        const gridButton = document.querySelector('.grid-button');
        if (gridButton && gridButton.classList.contains('active')) {
            updateGridCoordinates();
        }
    }

    function dragElement(elmnt) {
        let pos1 = 0, pos2 = 0, pos3 = 0, pos4 = 0;
        const header = document.getElementById(elmnt.id + 'Header');

        if (header) {
            header.onmousedown = dragMouseDown;
        } else {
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
            elmnt.style.top = (elmnt.offsetTop - pos2) + 'px';
            elmnt.style.left = (elmnt.offsetLeft - pos1) + 'px';
        }

        function closeDragElement() {
            document.onmouseup = null;
            document.onmousemove = null;
        }
    }

    // ====
    // INITIALIZATION
    // ====
    document.addEventListener('DOMContentLoaded', function() {
        initializeEditor();

        // Load file from URL if present
        const urlParams = new URLSearchParams(window.location.search);
        const filenameFromUrl = urlParams.get('file');

        if (filenameFromUrl) {
            fetch(`get_code.php?file=${encodeURIComponent(filenameFromUrl)}`)
                .then(response => {
                    if (response.ok) {
                        return response.text();
                    } else {
                        throw new Error('File not found.');
                    }
                })
                .then(code => {
                    editor.setValue(code);
                    replayData = [];

                    const cleanFilename = filenameFromUrl.replace('.py', '');
                    const parts = cleanFilename.split('_');

                    if (parts.length >= 3) {
                        const course = parts[0];
                        const studentNameFromFile = parts[1];
                        const exerciseName = parts[2];

                        document.getElementById('course-selector').value = course;
                        document.getElementById('exercise-name').value = exerciseName;

                        if (IS_TEACHER) {
                            document.getElementById('student-name').value = studentNameFromFile.replace(/-/g, ' ');
                        }
                    }

                    currentFilename = filenameFromUrl;
                    document.getElementById('download-button').disabled = false;
                    document.getElementById('share-button').disabled = false;
                    isCodeSaved = true;
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('\nOops! . . . \nError loading code. There is no code with this file name. \n\nPlease check the file name.');
                });
        }

        // Load replay history if file exists
        if (filenameFromUrl) {
            const replayFilename = filenameFromUrl.replace('.py', '.replay.json');
            fetch(`get_replay_data.php?filename=${replayFilename}`)
                .then(response => response.json())
                .then(historyData => {
                    replayData = Array.isArray(historyData) ? historyData : [];
                    console.log(`Successfully loaded ${replayData.length} previous replay snapshots for this file.`);
                })
                .catch(error => {
                    console.error('Could not load previous replay history:', error);
                    replayData = [];
                });
        }

        // Drag functionality for output panel
        const drag = document.getElementById('drag');
        const output = document.getElementById('output');
        const turtleCanvas = document.getElementById('turtle-canvas');

        if (drag) {
            drag.addEventListener('mousedown', function(e) {
                isDragging = true;
            });

            document.addEventListener('mousemove', function(e) {
                if (!isDragging) return;
                const containerHeight = document.querySelector('.output-container').offsetHeight;
                const offsetY = e.clientY - document.querySelector('.output-container').offsetTop;
                const percentage = (offsetY / containerHeight) * 100;
                output.style.height = percentage + '%';
                turtleCanvas.style.height = (100 - percentage) + '%';
            });

            document.addEventListener('mouseup', function() {
                isDragging = false;
            });
        }

        // Resizable panels
        const dragBar = document.getElementById('drag-bar');
        const leftPanel = document.getElementById('editor-panel');
        const container = document.querySelector('.resizable-container');

        if (dragBar && leftPanel && container) {
            let isResizing = false;

            dragBar.addEventListener('mousedown', function(e) {
                e.preventDefault();
                isResizing = true;
                document.addEventListener('mousemove', handleMouseMove);
                document.addEventListener('mouseup', stopResize);
            });

            function handleMouseMove(e) {
                if (!isResizing) return;
                const containerRect = container.getBoundingClientRect();
                let newLeftWidth = e.clientX - containerRect.left;

                const minWidth = 150;
                const maxWidth = container.clientWidth - minWidth;

                if (newLeftWidth < minWidth) newLeftWidth = minWidth;
                if (newLeftWidth > maxWidth) newLeftWidth = maxWidth;

                leftPanel.style.width = (newLeftWidth / container.clientWidth) * 100 + '%';
            }

            function stopResize() {
                isResizing = false;
                document.removeEventListener('mousemove', handleMouseMove);
                document.removeEventListener('mouseup', stopResize);
            }
        }

        // Turtle modal setup
        const turtleModal = document.getElementById('turtleModal');
        const closeButton = document.getElementById('closeTurtleModal');
        const gridToggleButton = document.getElementById('grid-toggle-button');
        const gridOverlay = document.getElementById('grid-overlay');

        if (turtleModal && closeButton) {
            dragElement(turtleModal);
            closeButton.onclick = function() {
                turtleModal.style.display = 'none';
            };
        }



        // Skulpt setup override
        if (Sk.TurtleGraphics) {
            const originalSetup = Sk.TurtleGraphics.Screen.prototype.setup;
            Sk.TurtleGraphics.Screen.prototype.setup = function(width, height) {
                resizeElements(width, height);
                originalSetup.call(this, width, height);
            };
        }

        // Turtle coordinates display
        const canvasStack = document.getElementById('canvas-stack');
        const coordsDisplay = document.getElementById('coords-display');

        if (canvasStack && coordsDisplay) {
            canvasStack.addEventListener('mousemove', function(event) {
                const rect = canvasStack.getBoundingClientRect();
                const canvasWidth = rect.width;
                const canvasHeight = rect.height;

                const mouseX = event.clientX - rect.left;
                const mouseY = event.clientY - rect.top;

                const turtleX = mouseX - (canvasWidth / 2);
                const turtleY = (canvasHeight / 2) - mouseY;

                coordsDisplay.textContent = `(${Math.round(turtleX)},${Math.round(turtleY)})`;
            });

            canvasStack.addEventListener('mouseleave', function() {
                coordsDisplay.textContent = '(x,y)';
            });
        }

        // My Files Modal
        updateGridCoordinates();
        const modal = document.getElementById('filesModal');
        const myFilesBtn = document.getElementById('my-files-button');
        const closeBtn = modal ? modal.querySelector('.close-button') : null;
        const fileListContainer = document.getElementById('fileListContainer');

        if (modal && myFilesBtn && closeBtn && fileListContainer) {
            myFilesBtn.onclick = function() {
                fileListContainer.innerHTML = '<p>Searching for files...</p>';
                modal.style.display = 'block';

                fetch('list_files.php')
                    .then(response => response.json())
                    .then(files => {
                        fileListContainer.innerHTML = '';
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
                                const a = document.createElement('a');
                                a.href = `index.php?file=${encodeURIComponent(fileInfo.filename)}`;
                                a.textContent = exerciseName;

                                a.addEventListener('click', function(e) {
                                    e.preventDefault();
                                    clearOutput();
                                    hideGridCoordinates();
                                    const codeUrl = `get_file_content.php?filename=${encodeURIComponent(fileInfo.filename)}`;
                                    const replayUrl = `get_replay_data.php?filename=${encodeURIComponent(fileInfo.filename.replace('.py', '.replay.json'))}`;

                                    Promise.all([
                                        fetch(codeUrl).then(res => res.json()),
                                        fetch(replayUrl).then(res => res.json())
                                    ])
                                        .then(([codeData, replayHistory]) => {
                                            editor.setValue(codeData.content || '');
                                            replayData = Array.isArray(replayHistory) ? replayHistory : [];
                                            console.log(`Loaded ${replayData.length} previous replay snapshots.`);

                                            const parts = fileInfo.filename.replace('.py', '').split('_');
                                            if (parts.length >= 3) {
                                                document.getElementById('course-selector').value = parts[0];
                                                document.getElementById('exercise-name').value = parts.slice(2).join('_');
                                            }
                                            modal.style.display = 'none';
                                        })
                                        .catch(error => {
                                            console.error('Error loading file and/or replay:', error);
                                            modal.style.display = 'none';
                                            alert('An error occurred while loading the file.');
                                        });
                                });

                                const dateSpan = document.createElement('span');
                                dateSpan.className = 'file-date';
                                dateSpan.textContent = fileInfo.date;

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
            };

            closeBtn.onclick = function() {
                modal.style.display = 'none';
            };

            window.onclick = function(event) {
                if (event.target == modal) {
                    modal.style.display = 'none';
                }
            };
        }

        // Teacher Dashboard Modal
        updateGridCoordinates();
        const teacherButton = document.getElementById('teacher-dashboard-button');
        if (teacherButton) {
            const teacherModal = document.getElementById('teacherFilesModal');
            const teacherCloseBtn = teacherModal ? teacherModal.querySelector('.close-button') : null;
            const teacherFileListContainer = document.getElementById('teacherFileListContainer');

            if (teacherModal && teacherCloseBtn && teacherFileListContainer) {
                teacherButton.onclick = function() {
                    teacherFileListContainer.innerHTML = '<p>Loading all student files...</p>';
                    teacherModal.style.display = 'block';

                    fetch('list_all_files.php')
                        .then(response => response.json())
                        .then(data => {
                            teacherFileListContainer.innerHTML = '';
                            if (data.error) {
                                teacherFileListContainer.innerHTML = `<p>Error: ${data.error}</p>`;
                                return;
                            }

                            for (const courseName in data) {
                                const courseHeader = document.createElement('div');
                                courseHeader.className = 'course-toggle';
                                courseHeader.textContent = `Curso: ${courseName}`;
                                teacherFileListContainer.appendChild(courseHeader);

                                const studentContainer = document.createElement('div');
                                studentContainer.className = 'student-list-container';
                                teacherFileListContainer.appendChild(studentContainer);

                                for (const studentName in data[courseName]) {
                                    const studentHeader = document.createElement('div');
                                    studentHeader.className = 'student-toggle';
                                    studentHeader.textContent = studentName.replace(/-/g, ' ');
                                    studentContainer.appendChild(studentHeader);

                                    const ul = document.createElement('ul');
                                    ul.className = 'student-file-list';
                                    data[courseName][studentName].forEach(fileInfo => {
                                        const exerciseName = fileInfo.filename.split('_').slice(2).join('_').replace('.py', '') || fileInfo.filename;
                                        const li = document.createElement('li');
                                        const a = document.createElement('a');
                                        a.href = '#';
                                        a.textContent = exerciseName;

                                        a.addEventListener('click', function(e) {
                                            e.preventDefault();
                                            clearOutput();
                                            hideGridCoordinates();
                                            const codeUrl = `get_file_content.php?filename=${encodeURIComponent(fileInfo.filename)}`;
                                            const replayUrl = `get_replay_data.php?filename=${encodeURIComponent(fileInfo.filename.replace('.py', '.replay.json'))}`;

                                            Promise.all([
                                                fetch(codeUrl).then(res => res.json()),
                                                fetch(replayUrl).then(res => res.json())
                                            ])
                                                .then(([codeData, replayHistory]) => {
                                                    editor.setValue(codeData.content || '');
                                                    replayData = Array.isArray(replayHistory) ? replayHistory : [];
                                                    console.log(`Loaded ${replayData.length} previous replay snapshots.`);

                                                    document.getElementById('course-selector').value = courseName;
                                                    document.getElementById('student-name').value = studentName.replace(/-/g, ' ');
                                                    document.getElementById('exercise-name').value = exerciseName;

                                                    const replayBtn = document.getElementById('replay-button');
                                                    if (replayBtn) replayBtn.style.display = 'inline-block';
                                                    teacherModal.style.display = 'none';
                                                })
                                                .catch(error => {
                                                    console.error('Error loading student file/replay:', error);
                                                    teacherModal.style.display = 'none';
                                                    alert('An error occurred while loading the file.');
                                                });
                                        });

                                        const dateSpan = document.createElement('span');
                                        dateSpan.className = 'file-date';
                                        dateSpan.textContent = fileInfo.date;
                                        li.appendChild(a);
                                        li.appendChild(dateSpan);
                                        ul.appendChild(li);
                                    });
                                    studentContainer.appendChild(ul);

                                    studentHeader.addEventListener('click', function(e) {
                                        e.stopPropagation();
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
                            teacherFileListContainer.innerHTML = '<p>An error occurred while fetching files.</p>';
                        });
                };

                teacherCloseBtn.onclick = function() {
                    teacherModal.style.display = 'none';
                };

                window.onclick = function(event) {
                    if (event.target == teacherModal) {
                        teacherModal.style.display = 'none';
                    }
                };
            }
        }
    });
</script>

<?php if ($isTeacher): ?>
    <script>
        // ====
        // REPLAY FUNCTIONALITY (TEACHER ONLY)
        // ====
        document.addEventListener('DOMContentLoaded', function() {
            const replayButton = document.getElementById('replay-button');
            if (!replayButton) return;

            const replayModal = document.getElementById('replayModal');
            const closeReplayModal = document.getElementById('closeReplayModal');

            let replayEditor = null;
            let replaySnapshots = [];
            let playerInterval = null;
            let currentSnapshotIndex = 0;

            function initializeReplayEditor() {
                if (!replayEditor) {
                    replayEditor = CodeMirror(document.getElementById('replay-editor-container'), {
                        mode: 'python',
                        lineNumbers: true,
                        theme: 'dracula',
                        lineWrapping: true,
                        indentUnit: 4,
                        tabSize: 4,
                        readOnly: true,
                        scrollbarStyle: 'simple'
                    });
                }
            }

            replayButton.addEventListener('click', function() {
                const course = document.getElementById('course-selector').value;
                let student = document.getElementById('student-name').value;
                let exercise = document.getElementById('exercise-name').value;

                if (!course || !student || !exercise) {
                    alert('Cannot start REPLAY. \nCourse, Student or Exercise info is missing.');
                    return;
                }

                student = student.trim().replace(/\s+/g, '-');
                exercise = exercise.trim().replace(/\s+/g, '-');

                const replayFilename = `${course}_${student}_${exercise}.replay.json`;

                fetch(`get_replay_data.php?filename=${replayFilename}`)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('REPLAY file not found on server.');
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (!data || data.length === 0) {
                            throw new Error('REPLAY file is empty or invalid.');
                        }

                        replaySnapshots = data;
                        initializeReplayEditor();
                        setupPlayer();
                        replayModal.style.display = 'block';
                    })
                    .catch(error => {
                        console.error('Error loading replay file:', error.message);
                        alert('Could not load the REPLAY for this file. \nIt may not exist or is empty.');
                    });
            });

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
                if (playerInterval) return;
                playPauseBtn.innerHTML = '&#9208;';
                playerInterval = setInterval(() => {
                    currentSnapshotIndex++;
                    if (currentSnapshotIndex >= replaySnapshots.length) {
                        pause();
                    } else {
                        updatePlayerState(currentSnapshotIndex);
                    }
                }, 150);
            }

            function pause() {
                clearInterval(playerInterval);
                playerInterval = null;
                playPauseBtn.innerHTML = '&#9658;';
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

                replayEditor.scrollTo(null, replayEditor.getScrollInfo().height);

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
                replayModal.style.display = 'none';
            };
        });
    </script>
<?php endif; ?>

</body>
</html>