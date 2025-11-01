<div>
  <style>
    #whiteboard {
      position: relative;
      background-color: white;
    }
  
    .draggable {
      position: absolute;
      cursor: move;
      user-select: text;
    }
  
    .resizable {
      resize: none;
      overflow: hidden;
    }
  
    #textA {
      color: black;
      transform: translateX(-50%);
      height: calc(1em * 1.2);
      text-align: center;
    }
  
  </style>
          <div style="position: relative; text-align: center; width: 840px; border: 1px solid black;" id="container">
          <img class="" src="{{asset('storage/'. $image->certificado)}}" alt="">
            <div id="text" class="draggable resizable" style="color: black; transform: translateX(-50%); height: calc(1em * 1.2); text-align: center; font-size: {{ $textStyles['fontSize'] }}; font-family: {{ $textStyles['fontFamily'] }}; font-weight: {{ $textStyles['fontWeight'] }};
              font-style: {{ $textStyles['fontStyle'] }}; left: {{ $textStyles['left'] }}; top: {{ $textStyles['top'] }};">
              NOMBRE
            </div>
            <input type="range" class="textSizeInput" min="5" max="50" value="{{$textStyles['fontSize']}}">
  
            <select id="fontSelector" class="fontSelector">
              <!-- Agrega más opciones de tipos de letra aquí -->
              <option value="Arial, sans-serif" {{$textStyles['fontFamily'] === 'Arial, sans-serif' ? 'selected' : ''}}>Arial</option>
              <option value="Times New Roman, serif" {{$textStyles['fontFamily'] === '"Times New Roman", serif' ? 'selected' : ''}}>Times New Roman</option>
              <option value="Verdana, sans-serif" {{$textStyles['fontFamily'] === 'Verdana, sans-serif' ? 'selected' : ''}}>Verdana</option>
              <option value="Courier New, monospace" {{$textStyles['fontFamily'] === '"Courier New", monospace' ? 'selected' : ''}}>Courier New</option>
              <option value="Impact, sans-serif" {{$textStyles['fontFamily'] === 'Impact, sans-serif' ? 'selected' : ''}}>Impact</option>
              <option value="Copperplate, sans-serif" {{$textStyles['fontFamily'] === 'Copperplate, sans-serif' ? 'selected' : ''}}>Copperplate</option>
              <option value="Georgia, serif" {{$textStyles['fontFamily'] === 'Georgia, serif' ? 'selected' : ''}}>Georgia</option>
              <option value="Trebuchet MS, sans-serif" {{$textStyles['fontFamily'] === '"Trebuchet MS", sans-serif' ? 'selected' : ''}}>Trebuchet MS</option>
              <option value="Lucida Console, monospace" {{$textStyles['fontFamily'] === '"Lucida Console", monospace' ? 'selected' : ''}}>Lucida Console</option>
              <option value="Comic Sans MS, cursive" {{$textStyles['fontFamily'] === '"Comic Sans MS", cursive' ? 'selected' : ''}}>Comic Sans MS</option>
            </select>
  
            <select id="fontStyleSelector" class="fontSelector">
              <option value="normal"{{$textStyles['fontStyle'] === 'normal' && $textStyles['fontWeight'] === 'normal'? 'selected' : ''}}>Normal</option>
              <option value="bold" {{$textStyles['fontStyle'] === 'normal' && $textStyles['fontWeight'] === 'bold'? 'selected' : ''}}>Bold</option>
              <option value="italic" {{$textStyles['fontStyle'] === 'italic' && $textStyles['fontWeight'] === 'normal'? 'selected' : ''}}>Italic</option>
              <option value="bold italic" {{$textStyles['fontStyle'] === 'italic' && $textStyles['fontWeight'] === 'bold' ? 'selected' : ''}}>Bold Italic</option>
  
            </select>
            <div id="textA" class="draggable resizable" style="color: blue; font-size: {{ $textAStyles['fontSize'] }}; font-family: {{ $textAStyles['fontFamily'] }}; font-weight: {{ $textAStyles['fontWeight'] }};
              font-style: {{ $textAStyles['fontStyle'] }}; left: {{ $textAStyles['left'] }}; top: {{ $textAStyles['top'] }};">
              En Calidad de Asistente
            </div>
            <input type="range" class="textASizeInput" min="5" max="50" value="10">
            
            <select id="fontASelector" class="fontSelector">
              <option value="Arial, sans-serif" {{$textAStyles['fontFamily'] === 'Arial, sans-serif' ? 'selected' : ''}}>Arial</option>
              <option value="Times New Roman, serif" {{$textAStyles['fontFamily'] === '"Times New Roman", serif' ? 'selected' : ''}}>Times New Roman</option>
              <option value="Verdana, sans-serif" {{$textAStyles['fontFamily'] === 'Verdana, sans-serif' ? 'selected' : ''}}>Verdana</option>
              <option value="Courier New, monospace" {{$textAStyles['fontFamily'] === '"Courier New", monospace' ? 'selected' : ''}}>Courier New</option>
              <option value="Impact, sans-serif" {{$textAStyles['fontFamily'] === 'Impact, sans-serif' ? 'selected' : ''}}>Impact</option>
              <option value="Copperplate, sans-serif" {{$textAStyles['fontFamily'] === 'Copperplate, sans-serif' ? 'selected' : ''}}>Copperplate</option>
              <option value="Georgia, serif" {{$textAStyles['fontFamily'] === 'Georgia, serif' ? 'selected' : ''}}>Georgia</option>
              <option value="Trebuchet MS, sans-serif" {{$textAStyles['fontFamily'] === '"Trebuchet MS", sans-serif' ? 'selected' : ''}}>Trebuchet MS</option>
              <option value="Lucida Console, monospace" {{$textAStyles['fontFamily'] === '"Lucida Console", monospace' ? 'selected' : ''}}>Lucida Console</option>
              <option value="Comic Sans MS, cursive" {{$textAStyles['fontFamily'] === '"Comic Sans MS", cursive' ? 'selected' : ''}}>Comic Sans MS</option>
  
              <!-- Agrega más opciones de tipos de letra aquí -->
            </select>
            <select id="fontAStyleSelector" class="fontSelector">
              <option value="normal"{{$textAStyles['fontStyle'] === 'normal' && $textAStyles['fontWeight'] === 'normal'? 'selected' : ''}}>Normal</option>
              <option value="bold" {{$textAStyles['fontStyle'] === 'normal' && $textAStyles['fontWeight'] === 'bold'? 'selected' : ''}}>Bold</option>
              <option value="italic" {{$textAStyles['fontStyle'] === 'italic' && $textAStyles['fontWeight'] === 'normal'? 'selected' : ''}}>Italic</option>
              <option value="bold italic" {{$textAStyles['fontStyle'] === 'italic' && $textAStyles['fontWeight'] === 'bold' ? 'selected' : ''}}>Bold Italic</option>
            </select>
            <img id="image" class="draggable" alt="Image" style="left: {{$qrAStyles['left']}}; top: {{$qrAStyles['top']}};" src="{{asset('qr.png')}}" width="70px"/>
            
          </div>
          <button id="miBoton" style="display:block; margin:20px auto; border:2px solid blue; color:blue; background:transparent; padding:8px 16px; border-radius:5px; cursor:pointer;">Guardar</button>{{$open}}
          <!-- descripcioncertificado
  horas
  footer
  encabezado
  asisx
  asisy
  
  
  ALTER TABLE cursos DROP COLUMN descripcioncertificado;
  
  ALTER TABLE cursos ADD descripcioncertificado VARCHAR(60); -->
      @push('js')
      <script>
        document.addEventListener('DOMContentLoaded', function() {
          const text = document.getElementById('text');
          const textA = document.getElementById('textA');
          const image = document.getElementById('image');
          const textSizeInput = document.querySelector('.textSizeInput');
          const textASizeInput = document.querySelector('.textASizeInput');
          const fontSelector = document.getElementById('fontSelector');
          const fontStyleSelector = document.getElementById('fontStyleSelector');
          const fontASelector = document.getElementById('fontASelector');
          const fontAStyleSelector = document.getElementById('fontAStyleSelector');
          const whiteboard = document.getElementById('whiteboard'); // Obtén el div contenedor
  
          function applyFontStyles(element, fontSelector, fontStyleSelector) {
            const selectedFont = fontSelector.value;
            const selectedStyle = fontStyleSelector.value;
            element.style.fontFamily = selectedFont;
            element.style.fontWeight = selectedStyle.includes('bold') ? 'bold' : 'normal';
            element.style.fontStyle = selectedStyle.includes('italic') ? 'italic' : 'normal';
          }
          
      
          fontSelector.addEventListener('change', function() {
            applyFontStyles(text, fontSelector, fontStyleSelector);
          });
      
          fontStyleSelector.addEventListener('change', function() {
            applyFontStyles(text, fontSelector, fontStyleSelector);
          });
      
          fontASelector.addEventListener('change', function() {
            applyFontStyles(textA, fontASelector, fontAStyleSelector);
          });
      
          fontAStyleSelector.addEventListener('change', function() {
            applyFontStyles(textA, fontASelector, fontAStyleSelector);
          });
          
          let selectedElement = null;
          let initialX = 0;
          let initialY = 0;
          let isResizing = false;
          let initialWidth = 0;
          let initialHeight = 0;
      
          function selectElement(event) {
            selectedElement = event.target;
            initialX = event.clientX - selectedElement.offsetLeft;
            initialY = event.clientY - selectedElement.offsetTop;
            initialWidth = selectedElement.offsetWidth;
            initialHeight = selectedElement.offsetHeight;
            document.addEventListener('mousemove', moveOrResizeElement);
            document.addEventListener('mouseup', releaseElement);
          }
      
          function moveOrResizeElement(event) {
            event.preventDefault();
            if (selectedElement !== null) {
              
              if (isResizing) {
                const widthDifference = event.clientX - initialX;
                const heightDifference = event.clientY - initialY;
                selectedElement.style.width = `${initialWidth + widthDifference}px`;
                selectedElement.style.height = `${initialHeight + heightDifference}px`;
              
                const newWidth = initialWidth + widthDifference;
                const newFontSize = Math.floor(newWidth / 4);
                selectedElement.style.fontSize = `${newFontSize}px`;
                if (selectedElement === text) {
                  textSizeInput.value = newFontSize;
                } else if (selectedElement === textA) {
                  textASizeInput.value = newFontSize;
                }
              } else {
                const newX = event.clientX - initialX;
                const newY = event.clientY - initialY;
                selectedElement.style.left = `${newX}px`;
                selectedElement.style.top = `${newY}px`;
              }
            }
          }
      
          function releaseElement() {
            selectedElement = null;
            isResizing = false;
            document.removeEventListener('mousemove', moveOrResizeElement);
            document.removeEventListener('mouseup', releaseElement);
          }
      
          text.addEventListener('mousedown', function(event) {
            event.preventDefault();
            selectElement(event);
          });
      
          textA.addEventListener('mousedown', function(event) {
            event.preventDefault();
            selectElement(event);
          });
      
          // Event listener for changing text size
          textSizeInput.addEventListener('input', function(event) {
            const newSize = event.target.value;
            text.style.fontSize = `${newSize}px`;
          });
      
          textASizeInput.addEventListener('input', function(event) {
            const newSize = event.target.value;
            textA.style.fontSize = `${newSize}px`;
          });
          
          image.addEventListener('mousedown', function(event) {
            event.preventDefault();
            selectElement(event);
          });
          
          fontSelector.addEventListener('change', function(event) {
            const selectedFont = event.target.value;
            text.style.fontFamily = selectedFont;
          });
      
          fontASelector.addEventListener('change', function(event) {
            const selectedFont = event.target.value;
            textA.style.fontFamily = selectedFont;
          });
         // Event listener for changing text size...
         /* textSizeInput.addEventListener('input', function(event) {
          const newSize = event.target.value;
          text.style.fontSize = `${newSize}px`;
          Livewire.emit('actualizarTexto', newSize);
        }); */
        
        });
  
      </script>
      <script>
        miBoton.addEventListener('click', function() {
      console.log('Haciendo clic en el botón'); // Verifica que se está haciendo clic en el botón
      const estilos = {
      textStyles: {
        fontSize: text.style.fontSize,
        fontFamily: text.style.fontFamily,
        fontWeight: text.style.fontWeight,
        fontStyle: text.style.fontStyle,
        left: text.style.left,
        top: text.style.top,
      },
      textAStyles: {
        fontSize: textA.style.fontSize,
        fontFamily: textA.style.fontFamily,
        fontWeight: textA.style.fontWeight,
        fontStyle: textA.style.fontStyle,
        left: textA.style.left,
        top: textA.style.top,
      },
      qrStyles: {
        left: image.style.left,
        top: image.style.top,
      }
    };
  
  
      Livewire.emit('guardarEstilos', estilos);
  });
      </script>
      @endpush
  </div>