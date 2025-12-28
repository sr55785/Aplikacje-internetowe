const styles: Record<string, string> = {
    "Styl pierwszy": "style-1.css",
    "Styl drugi": "style-2.css",
    "Styl trzeci": "style-3.css"
}

function changeStyle(styleName: string): void{
    const oldLink = document.getElementById("style-link");

    if (oldLink) {
        oldLink.remove();
    }
    const newLink = document.createElement("link");
    newLink.id = "style-link";
    newLink.rel = "stylesheet";
    newLink.href = `/${styleName}`;

    document.head.appendChild(newLink);
    console.log(`Zmieniono styl na: ${styleName}`);
}

function styleLinks(): void {
    const footer = document.getElementById("footer");
    if (!footer) return;

    footer.innerHTML = "";

    const menu = document.createElement("menu");

    for (const name in styles) {
        const file = styles[name];

        const link = document.createElement("a");
        link.href = "#";
        link.innerText = name;
        link.style.marginRight = "15px";
        link.onclick = function(e) {
            e.preventDefault();
            changeStyle(file);
        }
        menu.appendChild(link);
    }
    footer.appendChild(menu);
}

window.onload = function() {
    styleLinks();
    changeStyle(styles["Styl pierwszy"]);
}