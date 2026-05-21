var editor = new FroalaEditor('textarea', {
    placeholderText: "Ingrese aquí el contenido...",
    heightMin: 250,
    heightMax: 500,
    language: "es"
});

function addProperty() {
    const currentContent = document.getElementById("contract_catalog_Content").value;
    const propertyKey = document.getElementById("contractPropierty").value;
    editor.html.set(currentContent.concat(propertyKey));
}