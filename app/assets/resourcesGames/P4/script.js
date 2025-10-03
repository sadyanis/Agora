document.addEventListener("DOMContentLoaded", () => {
  const grid = document.getElementById("grid");
  const rows = 6; // Nombre de lignes
  const cols = 7; // Nombre de colonnes

  // Créer une matrice 2D pour représenter la grille
  const gridArray = Array.from({ length: rows }, () => Array(cols).fill(null));

  // Ajouter un événement "mouseenter" et "mouseleave" pour chaque colonne
  const cells = Array.from(grid.children);

  cells.forEach((cell, index) => {
      const col = index % cols; // Calculer la colonne

      // Survol de la colonne (ajouter la classe "hover")
      cell.addEventListener("mouseenter", () => {
          for (let i = col; i < cells.length; i += cols) {
              cells[i].classList.add("hover");
          }
      });

      // Sortie du survol (retirer la classe "hover")
      cell.addEventListener("mouseleave", () => {
          for (let i = col; i < cells.length; i += cols) {
              cells[i].classList.remove("hover");
          }
      });

      // Ajouter un événement "click" sur chaque cellule
      cell.addEventListener("click", () => {
          dropToken(col); // Calculer la colonne cliquée
      });
  });

  function dropToken(col) {
    for (let row = rows - 1; row >= 0; row--) {
        if (!gridArray[row][col]) {
            gridArray[row][col] = "player1"; // Update the virtual grid

            // Create the token element
            const tokenImg = document.createElement("img");
            tokenImg.src = redTokenSrc; // Use the red token image
            tokenImg.alt = "Jeton";
            tokenImg.classList.add("token");

            // Append the token to the grid container (absolute positioning)
            grid.appendChild(tokenImg);

            // Calculate the starting and ending positions
            const cell = cells[row * cols + col];
            const cellRect = cell.getBoundingClientRect();
            const gridRect = grid.getBoundingClientRect();

            // Set the initial position of the token (top of the grid)
            tokenImg.style.position = "absolute";
            tokenImg.style.left = `${cellRect.left - gridRect.left}px`;
            tokenImg.style.top = `0px`;

            // Animate the token to its final position
            setTimeout(() => {
                tokenImg.style.transition = "top 0.5s ease-in";
                tokenImg.style.top = `${cellRect.top - gridRect.top}px`;
            }, 0);

            // After the animation, append the token to the correct cell
            setTimeout(() => {
                cell.appendChild(tokenImg);
                tokenImg.style.position = "static"; // Reset position
                tokenImg.style.transition = ""; // Remove transition
            }, 500); // Match the animation duration

            break;
        }
    }
}
});