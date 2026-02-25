function longitudCadenasArray(arr) {
  return arr.map(nombre => nombre.length);
}

console.log(longitudCadenasArray(['Gabriel', 'Fabian', 'Guillermo']));

console.log(longitudCadenasArray([]));

console.log(longitudCadenasArray(['Prueba', 'Inventario']));