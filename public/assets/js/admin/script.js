const token = $('meta[name="csrf-token"]').attr("content");
const baseUrl = window.location.origin;
let pond;

$(() => {
    // Activity Logs
    if (window.location.href === route("admin.activity_logs.index")) {
        const columns = [
            {
                data: "id",
                render(data, type, row) {
                    return row.DT_RowIndex;
                },
            },
            { data: "description" },
            {
                data: "created_at",
                render(data) {
                    return formatDate(data, "datetime");
                },
            },
            { data: "properties.ip" },
        ];
        c_index(
            $(".activitylog_dt"),
            route("admin.activity_logs.index"),
            columns
        );
    }

    // Species
    if (window.location.href === route("admin.species.index")) {
        const columns = [
            {
                data: "id",
                render(data, type, row) {
                    return row.DT_RowIndex;
                },
            },
            // {
            //     data: "featured_photo",
            //     render(data) {
            //         return handleNullImage(data);
            //     },
            // },

            { data: "scientific_name" },
            { data: "generic_name" },
            { data: "family" },
            { data: "description" },
            { data: "category" },
            {
                data: "created_at",
                render(data) {
                    return formatDate(data, "full");
                },
            },
            { data: "actions", orderable: false, searchable: false },
        ];

        const table = c_index(
            $(".specie_dt"),
            route("admin.species.index"),
            columns
        );
    }

    //Category;
    if (window.location.href === route("admin.categories.index")) {
        const columns = [
            {
                data: "id",
                render(data, type, row) {
                    return row.DT_RowIndex;
                },
            },
            { data: "name" },
            { data: "actions", orderable: false, searchable: false },
        ];
        c_index($(".category_dt"), route("admin.categories.index"), columns);
    }

    // Location
    if (window.location.href === route("admin.locations.index")) {
        const columns = [
            {
                data: "id",
                render(data, type, row) {
                    return row.DT_RowIndex;
                },
            },
            { data: "plant_uniqid" },
            { data: "specie" },
            { data: "name" },
            { data: "latitude" },
            { data: "longitude" },
            {
                data: "created_at",
                render(data) {
                    return formatDate(data, "full");
                },
            },
            { data: "actions", orderable: false, searchable: false },
        ];
        c_index($(".location_dt"), route("admin.locations.index"), columns);
    }

    // Plantation
    if (window.location.href === route("admin.plantations.index")) {
        const columns = [
            {
                data: "id",
                render(data, type, row) {
                    return row.DT_RowIndex;
                },
            },
            { data: "no_accessions" },
            { data: "species" },
            { data: "scientific_name" },
            { data: "family_name" },
            { data: "accesion_no" },
            { data: "collection_date" },
            { data: "collection_place" },
            { data: "latitude" },
            { data: "longitude" },
            { data: "seeds" },
            { data: "seedlings" },
            { data: "wildlings" },
            { data: "cuttings" },
            { data: "marcotted" },
            { data: "total_propagation" },
            { data: "plantation_site" },
            { data: "code" },
            { data: "actions", orderable: false, searchable: false },
        ];
        c_index($(".plantation_dt"), route("admin.plantations.index"), columns);
    }

    //old Plantation
    if (window.location.href === route("admin.plantations.index")) {
        const columns = [
            {
                data: "id",
                render(data, type, row) {
                    return row.DT_RowIndex;
                },
            },
            { data: "specie" },
            { data: "location" },
            { data: "method" },
            {
                data: "planted_at",
                render(data) {
                    return formatDate(data, "full");
                },
            },
            {
                data: "created_at",
                render(data) {
                    return formatDate(data, "full");
                },
            },
            { data: "actions", orderable: false, searchable: false },
        ];
        c_index($(".plantation_dt"), route("admin.plantations.index"), columns);
    }

    //User;
    if (window.location.href === route("admin.users.index")) {
        const columns = [
            { data: "id" },
            {
                data: "avatar",
                render(data) {
                    return handleNullAvatar(data);
                },
            },
            { data: "name" },
            {
                data: "email_verified_at",
                render(data) {
                    return isVerified(data);
                },
            },
            {
                data: "role",
                render(data) {
                    return `<span class='badge badge-primary'>${data}</span>`;
                },
            },
            {
                data: "is_activated",
                render(data) {
                    return isActivated(data);
                },
            },
            {
                data: "created_at",
                render(data) {
                    return formatDate(data.date, "full");
                },
            },
            { data: "actions", orderable: false, searchable: false },
        ];
        c_index($(".user_dt"), route("admin.users.index"), columns);
    }
});

//=========================================================
// Custom Functions()
// Custom Functions()

document.addEventListener("DOMContentLoaded", function (event) {
    // initiate global glightbox

    setTimeout(() => {
        GLightbox({
            selector: ".glightbox",
        });
    }, 1000);
});
