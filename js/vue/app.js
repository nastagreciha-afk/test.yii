new Vue({
    el: '#app',
    data: {
        categories: []
    },
    created() {
        fetch('index.php?r=category/listApi')
            .then(response => response.json())
            .then(data => {
                this.categories = data;
            })
            .catch(err => console.error(err));
    }
});
