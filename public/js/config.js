(window.config = {
    colors: {
        primary: window.Helpers.getCssVar("primary"),
        secondary: window.Helpers.getCssVar("secondary"),
        success: window.Helpers.getCssVar("success"),
        info: window.Helpers.getCssVar("info"),
        warning: window.Helpers.getCssVar("warning"),
        danger: window.Helpers.getCssVar("danger"),
        dark: window.Helpers.getCssVar("dark"),
        black: window.Helpers.getCssVar("pure-black"),
        white: window.Helpers.getCssVar("white"),
        cardColor: window.Helpers.getCssVar("paper-bg"),
        bodyBg: window.Helpers.getCssVar("body-bg"),
        bodyColor: window.Helpers.getCssVar("body-color"),
        headingColor: window.Helpers.getCssVar("heading-color"),
        textMuted: window.Helpers.getCssVar("secondary-color"),
        borderColor: window.Helpers.getCssVar("border-color"),
    },
    colors_label: {
        primary: window.Helpers.getCssVar("primary-bg-subtle"),
        secondary: window.Helpers.getCssVar("secondary-bg-subtle"),
        success: window.Helpers.getCssVar("success-bg-subtle"),
        info: window.Helpers.getCssVar("info-bg-subtle"),
        warning: window.Helpers.getCssVar("warning-bg-subtle"),
        danger: window.Helpers.getCssVar("danger-bg-subtle"),
        dark: window.Helpers.getCssVar("dark-bg-subtle"),
    },
    fontFamily: window.Helpers.getCssVar("font-family-base"),
    enableMenuLocalStorage: !0,
    dtOptions: {
        serverSide: true,
        processing: false,
        orderCellsTop: true,
        scrollX: true,
        columnDefs: [
            {
                targets: "no-sort",
                orderable: false,
            },
        ],
        order: [],
        // pagingType: "simple_numbers",
        // dom: '<"d-flex justify-content-between align-items-center mb-1"li>rtp',
        language: {
            // sLengthMenu: "_MENU_",
            search: "",
            searchPlaceholder: "Search...",
            paginate: {
                first: '<i class="icon-base bx bx-chevrons-left icon-18px"></i>',
                last: '<i class="icon-base bx bx-chevrons-right icon-18px"></i>',
                next: '<i class="icon-base bx bx-chevron-right icon-18px"></i>',
                previous:
                    '<i class="icon-base bx bx-chevron-left icon-18px"></i>',
            },
        },
        drawCallback: function (settings) {},
        initComplete: function () {
            let table = this.api(); // Mendapatkan instansi DataTable
            // Mendapatkan elemen DOM dari tabel
            let tableNode = table.table().node();
            // Mengambil ID tabel dari elemen DOM
            let tableId = tableNode.id;
            // Menampilkan ID tabel di console
            console.log("ID Tabel already initial with id: ", tableId);
            this.api()
                .columns()
                .every(function (index) {
                    let column = this;
                    let elm = $(column.header())
                        .parents("thead")
                        .find(
                            `tr:nth-child(2) th:nth-child(${
                                index + 1
                            }) .dt-column-title`
                        )
                        .children();
                    if (elm.data("filter")) {
                        const search = DataTable.util.debounce(function (
                            val,
                            field
                        ) {
                            table.columns(index).search(val).draw();
                        },
                        500);

                        if (elm.is("select")) {
                            elm.on("select2:unselecting", function (e) {
                                setTimeout(() => {
                                    table.ajax.reload(null, false);
                                }, 1000);
                            });
                        }

                        if (
                            elm.is("select") ||
                            elm.prop("type") == "date" ||
                            elm.prop("type") == "daterange" ||
                            elm.hasClass("flatpickr-input")
                        ) {
                            elm.change(function () {
                                table
                                    .columns(index)
                                    .search($(this).val())
                                    .draw();
                            });
                        } else {
                            elm.keyup(function () {
                                search($(this).val(), $(this).data("filter"));
                            });
                        }

                        // 🔥 Apply search dari query param jika ada value
                        const urlParams = new URLSearchParams(
                            window.location.search
                        );
                        const defaultFilter = Array.from(urlParams.keys()).some(
                            (key) => key.startsWith("filter[")
                        );
                        if (defaultFilter && elm.val()) {
                            table.columns(index).search(elm.val()).draw();
                        }
                    }
                });
        },
    },
    notyfOptions: {
        duration: 3000,
        ripple: true,
        dismissible: true,
        position: {
            x: "right",
            y: "top",
        },
        types: [
            {
                type: "info",
                background: window.Helpers.getCssVar("info"),
                className: "notyf__info",
                icon: {
                    className:
                        "icon-base bx bxs-info-circle icon-md text-white",
                    tagName: "i",
                },
            },
            {
                type: "warning",
                background: window.Helpers.getCssVar("warning"),
                className: "notyf__warning",
                icon: {
                    className: "icon-base bx bxs-error icon-md text-white",
                    tagName: "i",
                },
            },
            {
                type: "success",
                background: window.Helpers.getCssVar("success"),
                className: "notyf__success",
                icon: {
                    className:
                        "icon-base bx bxs-check-circle icon-md text-white",
                    tagName: "i",
                },
            },
            {
                type: "error",
                background: window.Helpers.getCssVar("danger"),
                className: "notyf__error",
                icon: {
                    className: "icon-base bx bxs-x-circle icon-md text-white",
                    tagName: "i",
                },
            },
        ],
    },
}),
    (window.assetsPath =
        document.documentElement.getAttribute("data-assets-path")),
    (window.templateName =
        document.documentElement.getAttribute("data-template")),
    "undefined" != typeof TemplateCustomizer &&
        (window.templateCustomizer = new TemplateCustomizer({
            displayCustomizer: !0,
            lang:
                localStorage.getItem(
                    "templateCustomizer-" + templateName + "--Lang"
                ) || "en",
            controls: [
                "color",
                "theme",
                // "skins",
                "semiDark",
                // "layoutCollapsed",
                // "layoutNavbarOptions",
                // "headerType",
                // "contentLayout",
                // "rtl",
            ],
        }));

// * INIT CONFIG

const swAlert = Swal.mixin({
    customClass: {
        confirmButton: "btn btn-primary bg-gradient-tw",
        cancelButton: "btn btn-danger bg-gradient-danger",
        denyButton: "btn btn-secondary bg-gradient-secondary",
    },
    cancelButtonText: "Batal",
    denyButtonText: "Tidak",
    confirmButtonText: "Ya, Lanjut",
    buttonsStyling: false,
    heightAuto: false,
});

function jqError(containerId, errors = {}) {
    if (errors) {
        const formElement = $(containerId);
        const fieldMessages = formElement.find("[data-field]");
        fieldMessages.each(function (_, element) {
            const errorContent = $(element).data("errorContent") || "";
            const successContent = $(element).data("successContent") || "";
            const error = errors[$(element).attr("data-field")];
            let content = successContent || "";
            if (error) {
                content = errorContent || error;
            }
            $(element).html(content);
        });
    }
}

function clockTimer() {
    const now = new Date();
    const hours = String(now.getHours()).padStart(2, "0");
    const minutes = String(now.getMinutes()).padStart(2, "0");
    const seconds = String(now.getSeconds()).padStart(2, "0");
    const day = String(now.getDate()).padStart(2, "0");
    const month = String(now.getMonth() + 1).padStart(2, "0");
    const year = now.getFullYear();
    const currentTime = `${day}/${month}/${year} ${hours}:${minutes}:${seconds}`;
    $("#currentTime").text(currentTime);
}

$(document).ready(function () {
    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });

    if ($("#currentTime").length) {
        clockTimer();
        setInterval(clockTimer, 1000);
    }

    $(document).on("input", ".input-upper,.input-lower", function (e) {
        const input = this;
        setTimeout(() => {
            if ($(this).hasClass("input-upper")) {
                input.value = input.value.toUpperCase();
            } else {
                input.value = input.value.toLowerCase();
            }
        }, 30);
    });

    if (typeof lightGallery === "function") {
        const dynamicGallery = lightGallery($("#lightgallery")[0], {
            dynamic: true,
            dynamicEl: [],
            autoplayFirstVideo: false,
            pager: false,
            iframeHeight: "90%",
            galleryId: "nature",
            plugins: [
                lgZoom,
                lgThumbnail,
                lgFullscreen,
                lgAutoplay,
                lgPager,
                lgRotate,
            ],
            speed: 500,
            thumbnail: true,
            animateThumb: true,
            zoomFromOrigin: true,
            allowMediaOverlap: true,
            toggleThumb: true,
            mobileSettings: {
                controls: true,
                showCloseIcon: true,
                download: true,
                rotate: false,
                autoplay: false,
            },
        });
        $(document).on("click", ".show_image", function (e) {
            e.preventDefault();
            let src = $(this).attr("src") ?? $(this).data("src");
            let thumb = $(this).data("thumb") ?? src;
            let alt = $(this).attr("alt") ?? $(this).data("alt");
            let iframe = $(this).data("iframe") ?? false;
            dynamicGallery.refresh([
                {
                    src,
                    thumb,
                    iframe,
                    subHtml: `<p>${alt}</p>`,
                },
            ]);
            dynamicGallery.openGallery();
        });
    }
});
