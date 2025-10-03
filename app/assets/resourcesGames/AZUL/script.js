document.addEventListener('DOMContentLoaded', () => {
    let player_pattern = true;
    console.log("Game ID:", gameId);
    console.log("Player ID:", playerID);
    console.log("Player turn:", turn);
    console.log("Players:", players);
    console.log("Player username :", playerUsername);
    console.log(nextPLayer(players,players.findIndex(player => player.id === playerID)));
    const endpoints = {

        center: `/api/game/${gameId}/center`,
        bag: `/api/game/${gameId}/bag`,
        tileLayings: `/api/game/${gameId}/tileLayings`,
        move: `/api/game/${gameId}/move`,
        wall: `/api/personalBoard/${playerID}/wall`,
        patternLine: `/api/personalBoard/${playerID}/patternLine`,
        floorLine: `/api/personalBoard/${playerID}/floorLine`,
        
    };

    let gameData = {
        center: {},
        tileLayings: [],
        patternLines: [],
        floorLine: [],
    };

    // Chargement initial
    setupMatrices();
    fetchCenter();
    fetchBag();
    fetchTileLayings();
    fetchPersonalWall(personalBoardID);
    fetchPatternLine(personalBoardID);
    console.log("personal board id", personalBoardID);
    fetchFloorLine(personalBoardID);
    setupPlayers(playerID,players); // Setup players with the initial data

    const rulesModal = document.getElementById("rules-modal");
    document.getElementById("rules-btn").addEventListener("click", () => rulesModal.style.display = "block");
    document.querySelector(".close-btn").addEventListener("click", () => rulesModal.style.display = "none");
    window.addEventListener("click", (e) => { if (e.target === rulesModal) rulesModal.style.display = "none"; });

    function fetchPersonalWall(personalBoardID) {
        console.log(personalBoardID);
        fetch(`/api/personalBoard/${personalBoardID}/wall`)
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    console.log("Wall:", data.wall);
                    setupWall(data.wall);
                } else {
                    console.error('Error fetching wall:', data.message);
                }
            }).catch(console.error);
    }
    function fetchPatternLine(personalBoardID) {
        fetch(`/api/personalBoard/${personalBoardID}/patternLine`)
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    setTileColorsFromJSON(data.patternLine);
                    console.log("NORMALEMENT TILES:", checkUndroppableTiles());
                    if(!checkUndroppableTiles()){
                        showWarning("Aucun emplacement disponible pour déposer une tuile."); // EB3ATH CENTRE LL BAG
                    }
                } else {
                    console.error('Error fetching pattern line:', data.message);
                }
            }).catch(console.error);
    }
    function fetchFloorLine(personalBoardID) {
        fetch(`/api/personalBoard/${personalBoardID}/floorLine`)
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    console.log("Floor Line:", data);
                    setupFloorLine(data.floorLine);
                    console.log(getFloorLine());
                } else {
                    console.error('Error fetching floor line:', data.message);
                }
            }).catch(console.error);
    }
    function fetchCenter() {
        fetch(endpoints.center)
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    console.log("Center:", data.center);
                    setupCenter(data.center);
                    gameData.center = data.center; // Mettre à jour gameData avec le centre
                    setCenterTilesFromJSON(gameData.center); // Ajouter les tuiles au centre
                } else {
                    console.error('Error fetching center:', data.message);
                }
            }).catch(console.error);
    }

    function fetchBag() {
        fetch(endpoints.bag)
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    console.log("Bag:", data.bag);
                } else {
                    console.error('Error fetching bag:', data.message);
                }
            }).catch(console.error);
    }

  
    function fetchTileLayings() {
        fetch(endpoints.tileLayings)
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    console.log("Tile Layings:", data.tileLayings);
                    setupFactories(data.tileLayings);
                    gameData.tileLayings = data.tileLayings; // Mettre à jour gameData avec les usines
                } else {
                    console.error('Error fetching tile layings:', data.message);
                }
            }).catch(console.error);
    }

   
    function setupCenter(center) {
        const centerFactory = document.getElementById('center-factory');
        centerFactory.innerHTML = '';
    
        Object.entries(center).forEach(([tileType, count]) => {
            for (let i = 0; i < count; i++) {
                const tileDiv = document.createElement('div');
                tileDiv.className = `tile color-${tileType}`;
                tileDiv.draggable = true;
                tileDiv.addEventListener('dragstart', dragStart);
                tileDiv.addEventListener('dragend', dragEnd);
                centerFactory.appendChild(tileDiv);
            }
        });
    }
    

    function setupFactories(tileLayings) {
        const factoriesContainer = document.getElementById('factories');
        factoriesContainer.innerHTML = '';
    
        tileLayings.forEach((factory, index) => {
            const factoryDiv = document.createElement('div');
            factoryDiv.id = `factory-${index + 1}`;
            factoryDiv.classList.add('factory');
    
            // Création des 2 conteneurs left et right
            const leftDiv = document.createElement('div');
            leftDiv.classList.add('tile-left');
    
            const rightDiv = document.createElement('div');
            rightDiv.classList.add('tile-right');
    
            // Générer les tuiles à partir de l'objet {color: count}
            let tiles = [];
            Object.entries(factory).forEach(([color, count]) => {
                for (let i = 0; i < count; i++) {
                    tiles.push(color);
                }
            });
    
            // Placer les 2 premières dans left et les suivantes dans right
            tiles.forEach((color, i) => {
                const tileDiv = document.createElement('div');
                tileDiv.className = `tile color-${color}`;
                tileDiv.draggable = true;
                tileDiv.addEventListener('dragstart', dragStart);
                tileDiv.addEventListener('dragend', dragEnd);
                
    
                if (i < 2) {
                    leftDiv.appendChild(tileDiv);
                } else {
                    rightDiv.appendChild(tileDiv);
                }
            });
    
            // Ajouter les left et right dans la factory
            factoryDiv.appendChild(leftDiv);
            factoryDiv.appendChild(rightDiv);
            factoriesContainer.appendChild(factoryDiv);
        });
    }
    

    function dragStart(e) {
        if (turn){
        dropSuccess = false;
        const colorClass = [...e.target.classList].find(cls => cls.startsWith('color-'));
        const parentFactoryId = e.target.closest('.factory')?.id || 'center-factory';
        console.log("parent factory id", parentFactoryId);
        let remainingTiles = [];
        let sameTilesCount = 0;

        if (parentFactoryId === 'center-factory') {
             remainingTiles = [...e.target.closest('.center-factory')?.querySelectorAll('.tile') || []]
            .filter(t => !(t.classList.contains(colorClass)) && t !== e.target);
             sameTiles = [...e.target.closest('.center-factory')?.querySelectorAll('.tile') || []]
            .filter(t => t.classList.contains(colorClass) && t !== e.target);
             sameTilesCount = sameTiles.length;
        }
        else {
         remainingTiles = [...e.target.closest('.factory')?.querySelectorAll('.tile') || []]
        .filter(t => !(t.classList.contains(colorClass)) && t !== e.target); 
         sameTiles = [...e.target.closest('.factory')?.querySelectorAll('.tile') || []]
        .filter(t => t.classList.contains(colorClass) && t !== e.target);
         sameTilesCount = sameTiles.length;
        }
        
        e.dataTransfer.setData('FactoryID', parentFactoryId);
        e.dataTransfer.setData('color', colorClass.split('-')[1]);
        e.dataTransfer.setData('remainingTiles', JSON.stringify(remainingTiles.map(t => t.className)));
        e.dataTransfer.setData('sameTilesCount', sameTilesCount);
        console.log("sameTilesCount", sameTilesCount);
        setTimeout(() => { e.target.style.display = 'none'; }, 0);
    }
    }
    function dragOver(e) {
        if (turn && player_pattern){
        e.preventDefault();
        }
    }

    function dragEnd(e) {
        if (turn && player_pattern){
        if (!dropSuccess) e.target.style.display = 'block';
        }
    }

    function drop(e) {
        console.log("drop");
        if (turn && player_pattern){
        e.preventDefault();
        
        const color = e.dataTransfer.getData('color');
        const sameTilesCount = parseInt(e.dataTransfer.getData('sameTilesCount'));
        const remainingTiles = JSON.parse(e.dataTransfer.getData('remainingTiles'));
        const centerFactory = document.getElementById('center-factory');
        const parentFactoryId = e.dataTransfer.getData('FactoryID');
        // Récupérer les couleurs de la ligne où on veut déposer la tuile
        const rowColors = getRowColorsForTile(e.target);
        // Vérifier si la ligne accepte la couleur
        const canDrop = rowColors.every(c => c === 'color-empty' || c === `color-${color}`);
        console.log("same tiles", sameTilesCount);
        if (canDrop && e.target.classList.contains('color-empty') && player_pattern ) {
            if (parentFactoryId != 'center-factory') {
                if (getRowLengthAvailable(e.target) >= (sameTilesCount +1)){
                    console.log("frows available", getRowLengthAvailable(e.target));
                    console.log('count', sameTilesCount);
                    console.log("fill row from right");
                    fillRowFromRight(parseInt(e.target.id.split('-')[1]), color, sameTilesCount + 1);
                }
                else{
                    addToFloorLine(color, sameTilesCount +1 - getRowLengthAvailable(e.target));
                    fillRowFromRight(parseInt(e.target.id.split('-')[1]), color,getRowLengthAvailable(e.target));
                    
                }
            dropSuccess = true;
            
            remainingTiles.forEach(cls => {
                const tile = document.createElement('div');
                tile.className = cls;
                tile.draggable = true;
                tile.addEventListener('dragstart', dragStart);
                tile.addEventListener('dragend', dragEnd);
                centerFactory.appendChild(tile);
                addToCenter(tile.classList[1], 1); // Ajouter la couleur au centre

            });
            document.getElementById(e.dataTransfer.getData('FactoryID'))?.querySelectorAll('.tile').forEach(t => t.remove());
            const FactoryID = parseInt(e.dataTransfer.getData('FactoryID').replace('factory-', ''), 10) - 1;
            removeFactory(FactoryID);
            moveTiles({
                center:  getCenterTiles(),
                tileLayings: gameData.tileLayings,
                patternLines: JSON.stringify(getTileColors()),
                floorLine: JSON.stringify(getFloorLine()),
                playerName:nextPLayer(players,players.findIndex(player => player.id === playerID)), // Nom du joueur qui va jouer
                playerID: playerID
            });
              
            }
            else{
                console.log("center factory");
                const centerFactory = document.getElementById('center-factory');
                const oneTiles = centerFactory.querySelector(`.tile.color-one`);
                if (oneTiles) {
                    oneTiles.remove(); // Supprimer la tuile du centre
                    addToFloorLine("one", 1); // Ajouter la couleur au centre
                }
                // check floor line
                if (getRowLengthAvailable(e.target) >= (sameTilesCount +1)){
                    fillRowFromRight(parseInt(e.target.id.split('-')[1]), color, sameTilesCount + 1);
                }
                else{
                    fillRowFromRight(parseInt(e.target.id.split('-')[1]), color,getRowLengthAvailable(e.target));
                    addToFloorLine(color, sameTilesCount+1 - getRowLengthAvailable(e.target));
                }
                removeTileFromCenter(e.dataTransfer.getData('color'));
                dropSuccess = true;
                console.log(getFloorLine());
                moveTiles({
                    center:  getCenterTiles(),
                    tileLayings: gameData.tileLayings,
                    patternLines: JSON.stringify(getTileColors()),
                    floorLine: JSON.stringify(getFloorLine()),
                    playerName:nextPLayer(players,players.findIndex(player => player.id === playerID)), // Nom du joueur qui va jouer
                    playerID: playerID
                });
                
            }
            console.log(gameData);
    
            


           
        } else {
            // Si la ligne ne peut pas accepter la couleur, afficher un avertissement
            showWarning("Impossible de déposer ici : ligne incompatible.");
        }
    }
    }

    function getRowColorsForTile(tile) {
        // Récupérer l'ID de la cellule
        const cellId = tile.id;
        
        // Extraire le numéro de ligne à partir de l'ID (par exemple, wallcell-0-4 -> ligne 0)
        const rowNumber = parseInt(cellId.split('-')[1]);
    
        // Récupérer toutes les cellules de la ligne (basé sur le rowNumber)
        const rowCells = [...document.querySelectorAll(`#semiMatrix .tile[id^="wallcell-${rowNumber}-"]`)];
        
        // Récupérer les couleurs des cellules de cette ligne
        const rowColors = rowCells.map(cell => {
            // Si la case est colorée
            if (cell.classList.contains('color-empty')) {
                return 'color-empty';
            } else {
                const colorClass = [...cell.classList].find(cls => cls.startsWith('color-'));
                return colorClass ? colorClass : 'color-empty';
            }
        });
    
        return rowColors;  // Retourne le tableau des couleurs de la ligne
    }
    
    function getRowLengthAvailable(tile) {
        const cellId = tile.id;
        
        // Extraire le numéro de ligne à partir de l'ID (par exemple, wallcell-0-4 -> ligne 0)
        const rowNumber = parseInt(cellId.split('-')[1]);
    
        // Récupérer toutes les cellules de la ligne (basé sur le rowNumber)
        const rowCells = [...document.querySelectorAll(`#semiMatrix .tile[id^="wallcell-${rowNumber}-"]`)];
        
        // Filtrer les cellules qui ont la classe 'color-empty'
        const emptyCells = rowCells.filter(cell => cell.classList.contains('color-empty'));
        
        return emptyCells.length;  // Retourne le nombre de cellules vides dans la ligne
    }
    
    
    



    function setupPlayers(playerID,players) {
        const playersContainer = document.getElementById('players');
        playersContainer.innerHTML = '';
    
        players.forEach((player, i) => {
            const playerDiv = document.createElement('div');
            playerDiv.classList.add('player');
            playerDiv.innerHTML = `
                <h3 id="score-p${i + 1}" class="score">${player.score} points</h3>
                <button id="player${i + 1}" class="button ${player.is_current ? 'actual' : ''}">${player.username}</button>
            `;
            playersContainer.appendChild(playerDiv);
    
            // Ajouter un événement de clic sur le bouton du joueur
            const playerButton = document.getElementById(`player${i + 1}`);
            playerButton.addEventListener('click', () => {
                console.log(i);
                setCurrentPlayer(i);
            });
        });
        
        updateTurnText(); // Affiche le tour du joueur actuel
        if (players[0].id == 1){
            setCurrentPlayer((playerID+1)%(players[0].id+1)); // Met à jour le joueur actuel
        }
        else{
            setCurrentPlayer(playerID%players[0].id); // Met à jour le joueur actuel
        }
        
    }

    function setCurrentPlayer(playerIndex) {
        // Désactiver le tour du joueur précédent
        document.querySelectorAll('.button').forEach(button => {
            button.classList.remove('actual');
        });
        if (playerIndex+players[0].id == playerID){
            player_pattern = true;
        }
        else{
            player_pattern = false;
        }
    
        // Activer le tour du nouveau joueur
        const newPlayerButton = document.getElementById(`player${playerIndex + 1}`);
        newPlayerButton.classList.add('actual');
        fetchPatternLine(playerIndex+personalBoards[0].id);
        resetfloorLine();
        fetchFloorLine(playerIndex+personalBoards[0].id);

        fetchPersonalWall(playerIndex+personalBoards[0].id);

    }

    function updateTurnText() {
        const username = players.find(player => player.turn === 1)?.username || 'Unknown';
        const turnText = document.getElementById('turn-text');
        if (!turnText) {
            const turnDiv = document.createElement('div');
            turnDiv.id = 'turn-text';
            turnDiv.style.position = 'fixed';
            turnDiv.style.top = '10px';
            turnDiv.style.left = '50%';
            turnDiv.style.transform = 'translateX(-50%)';
            turnDiv.style.fontSize = '20px';
            turnDiv.style.fontWeight = 'bold';
            document.body.appendChild(turnDiv);
        }
        document.getElementById('turn-text').textContent = `${username}'s turn`;
    }
    
     function checkUndroppableTiles() {
        const availableLines = [];

        // Get all lines from the pattern line semi-matrix
        for (let i = 0; i < 5; i++) {
        const rowCells = [...document.querySelectorAll(`#semiMatrix .tile[id^="wallcell-${i}-"]`)];
        const rowColors = rowCells.map(cell => {
        if (cell.classList.contains('color-empty')) {
            return 'color-empty';
        } else {
        const colorClass = [...cell.classList].find(cls => cls.startsWith('color-'));
            return colorClass ? colorClass : 'color-empty';
        }
        });

    // Check if the line is available (contains at least one empty cell)
        const hasEmptyCell = rowCells.some(cell => cell.classList.contains('color-empty'));
        if (hasEmptyCell) {
        const lineColor = rowColors.find(color => color !== 'color-empty') || 'color-empty';
        availableLines.push({ lineIndex: i, color: lineColor });
        }
        }
        console.log("Available lines:", availableLines);

// Check factories and center for tiles
        const remainingTilesFactories = document.querySelectorAll('.factory .tile');
        const remainingTilesCenter = document.querySelectorAll('#center-factory .tile');
        const allRemainingTiles = [...remainingTilesFactories, ...remainingTilesCenter];

        for (const tile of allRemainingTiles) {
            const colorClass = [...tile.classList].find(cls => cls.startsWith('color-'));
            const color = colorClass.split('-')[1];

// Check if the color is available in any of the available lines
        const isColorAvailable = availableLines.some(line => line.color === 'color-empty' || line.color === `color-${color}`);
        if (isColorAvailable) {
            return true; // At least one tile can be dropped
        }
        }

// If no tiles can be dropped, return false
        return false;
        }
    

    function moveTiles(gameData) {
        console.log("Moving tiles with data:", gameData);
        fetch(endpoints.move, {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(gameData) // Convertir les données en JSON
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                console.log("Tiles moved", data);
                fetchCenter();
                fetchTileLayings();
                turn = false;
            } else {
                console.error('Error moving tiles:', data);
               
            }
        }).catch(console.error);
    }

    function setupMatrices() {
        let queue = [];
        queue.push('blue','yellow','red','black','white');
        let tile = queue.shift();
        
        for (let i = 0; i < 5; i++) {
            for (let j = 0; j < 5; j++) {
                const fullCell = document.createElement('div');
                fullCell.classList.add('tile');
                fullCell.classList.add('board-tile');
                fullCell.classList.add('wall-tile');
                fullCell.id = `cell-${i}-${j}`;
                fullCell.classList.add(`color-${tile}`);
                if (j != 4){
                    queue.push(tile);
                    tile = queue.shift();
                }
               
                
                fullMatrix.appendChild(fullCell);
    
                // Diagonale inverse: cellules sur et à droite de la diagonale inverse
                if (j >= (4 - i)) { // Ajustement pour la diagonale inverse
                    const cell = document.createElement('div');
                    cell.classList.add('tile');
                    cell.classList.add('board-tile');
                    cell.classList.add('pattern-tile');
                    cell.classList.add('color-empty');
                    cell.id = `wallcell-${i}-${j}`;
                    cell.addEventListener('dragover', dragOver);
                    cell.addEventListener('drop', drop);
                    semiMatrix.appendChild(cell);
                } else {
                    const cell = document.createElement('div');
                    cell.classList.add('tile');
                    cell.style.visibility = 'hidden'; // Cacher les cellules avant la diagonale inverse
                    semiMatrix.appendChild(cell);
                }
            }
        }
      }


      function showWarning(message) {
        // Créer la modale (popup)
        const popup = document.createElement('div');
        popup.classList.add('popup');
        popup.innerHTML = `
            <div class="popup-content">
                <p>${message}</p>
            </div>
        `;
        
        // Ajouter le popup à la page
        document.body.appendChild(popup);
    
        // Afficher le popup pendant 2 secondes, puis le supprimer
        setTimeout(() => {
            popup.remove();
        }, 2000);
    }

    function addToCenter(key, value) {
        // Vérifier si `center` est bien un objet
        if (typeof gameData.center !== 'object') {
            console.error('gameData.center is not an object, resetting to an empty object.');
            gameData.center = {};  // Réinitialiser `center` si ce n'est pas un objet
        }
    
        // Vérifier si la clé existe déjà dans `center`
        if (gameData.center.hasOwnProperty(key)) {
            // Si la clé existe, additionner la valeur
            gameData.center[key] += value;
        } else {
            // Sinon, créer la nouvelle clé avec sa valeur
            gameData.center[key] = value;
        }
    }

    function removeFactory(factoryId) {
        let factories = gameData.tileLayings;
        let factory = factories[factoryId];
        if (factory) {
            // Vider l'objet de la factory dans gameData
            factories[factoryId] = {}; // Remplace le contenu de l'usine par un objet vide
            gameData.tileLayings = factories; // Mettre à jour gameData avec les usines modifiées
            console.log("Factory emptied. Updated tile layings:", gameData.tileLayings);
        } else {
            console.error("Factory not found:", factoryId);
        }
    }
    


    // Collection pour les tuiles de semiMatrix
const matrixCollection = [
    { id: 'wallcell-0-4', color: 'empty' },
    { id: 'wallcell-1-3', color: 'empty' },
    { id: 'wallcell-1-4', color: 'blue' },
    { id: 'wallcell-2-2', color: 'empty' },
    { id: 'wallcell-2-3', color: 'empty' },
    { id: 'wallcell-2-4', color: 'red' },
    { id: 'wallcell-3-1', color: 'empty' },
    { id: 'wallcell-3-2', color: 'empty' },
    { id: 'wallcell-3-3', color: 'empty' },
    { id: 'wallcell-3-4', color: 'empty' },
    { id: 'wallcell-4-0', color: 'empty' },
    { id: 'wallcell-4-1', color: 'empty' },
    { id: 'wallcell-4-2', color: 'empty' },
    { id: 'wallcell-4-3', color: 'empty' },
    { id: 'wallcell-4-4', color: 'empty' }
];

// Fonction pour remplir la ligne de la matrice de droite à gauche
function fillRowFromRight(rowNumber, color, numTiles) {
    const rowCells = document.querySelectorAll(`#semiMatrix .tile[id^="wallcell-${rowNumber}-"]`);
    
    // Vérifier que numTiles ne dépasse pas la longueur de la ligne
    if (numTiles > rowCells.length) {
        console.error("Not enough cells in the row to fill.");
        return;
    }

    // Remplir de droite à gauche sans écraser les cases déjà remplies
    for (let i = rowCells.length - 1, tileIndex = 0; tileIndex < numTiles; i--) {
        const cell = rowCells[i];
        
        // Vérifier si la case est vide avant de la remplir
        if (cell.classList.contains('color-empty')) {
            // Mettre à jour la couleur de la case
            cell.classList.remove('color-empty');
            cell.classList.add(`color-${color}`);

            // Mettre à jour la collection avec la nouvelle couleur
            const cellId = cell.id;
            const cellIndex = matrixCollection.findIndex(tile => tile.id === cellId);
            if (cellIndex !== -1) {
                matrixCollection[cellIndex].color = color;  // Modifier la couleur dans la collection
            }

            tileIndex++; // Incrémenter uniquement si une tuile a été placée
        }
    }
}

function getTileColors() {
    const tiles = document.querySelectorAll('.pattern-tile');
    const matrixCollection = [];

    tiles.forEach(tile => {
        // Vérifier si la tuile est visible
        if (tile.style.visibility !== 'hidden') {
            const id = tile.id;
            const colorClass = [...tile.classList].find(className => className.startsWith('color-'));
            const color = colorClass ? colorClass.replace('color-', '') : 'empty';  // Par défaut 'empty' si pas de couleur
            matrixCollection.push({ id: id, color: color });
        }
    });

    return matrixCollection;

}

function setTileColorsFromJSON(matrixCollection) {
    matrixCollection.forEach(item => {
        const tile = document.getElementById(item.id);
        if (tile && tile.classList.contains('pattern-tile')) {
                tile.classList.remove('color-empty');
                tile.classList.remove('color-blue');
                tile.classList.remove('color-red');
                tile.classList.remove('color-yellow');
                tile.classList.remove('color-black');
                tile.classList.remove('color-white');
                
                tile.classList.add(`color-${item.color}`);
            
        }
    });
}
function getCenterTiles() {
    const centerTiles = document.querySelectorAll('#center-factory .tile');
    const colorCount = {};
    console.log("center tiles oooooooooooooooo", centerTiles);

   /* if(centerTiles instanceof Object){
        return { ['one']: 1 };
    }
    else{*/
        centerTiles.forEach(tile => {
      const colorClass = [...tile.classList].find(c => c.startsWith('color-'));
      const color = colorClass ? colorClass.replace('color-', '') : 'empty';
  
      // Compter le nombre d'occurrences de chaque couleur
      if (colorCount[color]) {
        colorCount[color]++;
      } else {
        colorCount[color] = 1;
      }
    });
  
    // Transformer en tableau du format [{"white": 4}, {"black": 1}, ...]
    const result = Object.entries(colorCount).map(([color, count]) => {
      return { [color]: count };
    });
  
    return result;
//}
  }
  

  function setCenterTilesFromJSON(centerCollection) { 
    const centerFactory = document.getElementById('center-factory');
    centerFactory.innerHTML = ''; // Vider le conteneur avant de le remplir
    
        /*if(centerCollection instanceof Object){
        const tileDiv = document.createElement('div');
        tileDiv.className = `tile color-one center-tile`;
        centerFactory.appendChild(tileDiv);*/
   // }
   // else{
    centerCollection.forEach(item => {
        // Récupérer la couleur et le nombre à partir de l'objet
        const color = Object.keys(item)[0];
        const count = item[color];

        // Créer 'count' div pour cette couleur
        for (let i = 0; i < count; i++) {
            const tileDiv = document.createElement('div');
            tileDiv.className = `tile color-${color} center-tile`;
            if (color != 'one') {
            tileDiv.draggable = true;
            tileDiv.addEventListener('dragstart', dragStart);
            tileDiv.addEventListener('dragend', dragEnd);
            
            }
            centerFactory.appendChild(tileDiv);
            
        }
    });
//}
}

function nextPLayer(players,currentPlayerID) {
    // Récupérer l'index du joueur actuel

    const currentPlayerIndex = currentPlayerID;
    console.log("Current player index:", currentPlayerIndex);
    // Calculer l'index du prochain joueur
    const nextPlayerIndex = (currentPlayerIndex + 1) % players.length;
    
    // Mettre à jour le joueur actuel dans le tableau des joueur
    console.log("Next player index:", nextPlayerIndex);
    return players[nextPlayerIndex]["username"];
}

function setupFloorLine(floorLine) {
    let floorLineContainer = document.getElementsByClassName('door');
    
    // Vérifie s'il y a au moins un élément avec la classe 'door'
    if (floorLineContainer.length === 0) {
        console.error('Aucun élément avec la classe "door" trouvé');
        return; // Ne continue pas si aucun élément n'est trouvé
    }
    
    // Si plusieurs éléments sont trouvés, nous nous assurons que 'i' ne dépasse pas le nombre d'éléments disponibles
    let i = 0;
    floorLine.forEach((tile, index) => {
        console.log("tile", tile);
        if (tile.color === 'empty') {
            // Si la couleur est 'empty', on ne fait rien
            return;
        }
        floorLineContainer[i].innerHTML = ''; // Vider le conteneur avant de le remplir
        const tileDiv = document.createElement('div');
        tileDiv.className = `tile color-${tile.color}`;
        floorLineContainer[i].appendChild(tileDiv);
        
        i++;
        
    });
}

    
function removeTileFromCenter(tile) {
    const centerFactory = document.getElementById('center-factory');
    const tilesToRemove = centerFactory.querySelectorAll(`.tile.color-${tile}`);
    if (tilesToRemove) {
        tilesToRemove.forEach(tile => {
            tile.remove();
        });
        console.log("Tile removed from center:", tile);
    } else {
        console.error("Tile not found in center:", tile);
    }
}

function getFloorLine() {
    const floorLine = document.querySelectorAll('.door');
    const matrixCollection = [];

    if (!floorLine || floorLine.length === 0) {
        console.error("No elements with class 'door' found.");
        return matrixCollection; // Return an empty collection if no doors are found
    }

    floorLine.forEach(door => {
        const tile = door.querySelector('.tile:not(.color-empty)');
        const id = door.id || null; // Ensure the door has an ID or set it to null
        if (tile) {
            const colorClass = [...tile.classList].find(className => className.startsWith('color-'));
            const color = colorClass ? colorClass.replace('color-', '') : 'empty'; // Default to 'empty' if no color
            matrixCollection.push({ id: id, color: color });
        } else {
            matrixCollection.push({ id: id, color: 'empty' });
        }
    });

    return matrixCollection;
}
function addToFloorLine(color, numTiles) {
    let floorArray = getFloorLine();


    // Ajouter les tuiles de la couleur spécifiée dans les cases vides en ordre croissant
    let emptyDoors = floorArray.filter(tile => tile.color === "empty");
    for (let i = 0; i < numTiles && i < emptyDoors.length; i++) {
        const emptyDoor = emptyDoors[i];
        const index = floorArray.findIndex(tile => tile.id === emptyDoor.id);
        if (index !== -1) {
            floorArray[index].color = color;
        }
    }

    console.log("num tiles", numTiles);
    console.log("color", color);
    console.log("floor array length", floorArray.length);
    console.log("floor array", floorArray);
    setupFloorLine(floorArray);
}

function resetfloorLine() {
    const floorLine = document.querySelectorAll('.door .tile');
    floorLine.forEach(door => {
        door.remove();
    });
}

function setupWall(wall) {
const wallCells = document.querySelectorAll('#fullMatrix .tile:not(.wall-tile)');
wallCells.forEach(cell => {
    cell.classList.add('wall-tile');
});
    wall.forEach((row, rowIndex) => {
        row.forEach((cell, colIndex) => {
            if (cell !== null) {
                const wallCell = document.getElementById(`cell-${rowIndex}-${colIndex}`);
                if (wallCell) {
                    wallCell.classList.remove('wall-tile');
                    console.log(`Cell [${rowIndex}, ${colIndex}] corresponds to:`, wallCell);
                }
            }
        });
    });
}

//addToFloorLine("blue", 2);
//setTileColorsFromJSON(updatedMatrixCollection);




// Exemple d'utilisation : Remplir 3 cases de la ligne 0 avec la couleur "blue"
//fillRowFromRight(2, 'blue', 3);

// Exemple d'utilisation : Remplir 2 cases de la ligne 1 avec la couleur "red"
//fillRowFromRight(1, 'red', 2);

  
});
