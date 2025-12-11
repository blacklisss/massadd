document.addEventListener('readystatechange', () => {
    if (document.readyState == 'complete') {
        const featureSelect = document.querySelector('.feature-select');
        const featureSelectDop = document.querySelector('.feature-select-dop');
        const featureValueWrapper = document.getElementById("massadd-form-wrapper");
        const featureValueWrapperDop = document.getElementById("massadd-form-wrapper-dop");
        const errOut = document.getElementById("err-output");

        featureSelect.addEventListener('change', (e, i) => {
            let that = e.target;
            fetch('?plugin=massadd&action=getfeaturevalue', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'feature_id=' + that.value + '&_csrf=' + csrf,
            }).then(response => response.json())
                .then(result => {
                    if (result.status == 'ok') {
                        let select = document.createElement('select');
                        select.setAttribute('name', 'feature_value');
                        let data = JSON.parse(result.data);
                        select.appendChild(Object.assign(document.createElement('option'), {
                            'value': 0,
                            'disabled': 'disabled',
                            'selected': 'selected',
                            textContent: 'Выбрать значение характеристики',
                        }));

                        for (i = 0; i < data.length; i++) {
                            let opt = Object.assign(document.createElement('option'), {
                                'value': data[i].id,
                                textContent: data[i].value
                            });
                            select.appendChild(opt);
                        }

                        featureValueWrapper.innerHTML = "";
                        featureValueWrapper.appendChild(select);
                    }
                });
        });

        featureSelectDop.addEventListener('change', (e, i) => {
            let that = e.target;
            fetch('?plugin=massadd&action=getfeaturevalue', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'feature_id=' + that.value + '&_csrf=' + csrf,
            }).then(response => response.json())
                .then(result => {
                    if (result.status == 'ok') {
                        let select = document.createElement('select');
                        select.setAttribute('name', 'feature_value_dop');
                        let data = JSON.parse(result.data);
                        select.appendChild(Object.assign(document.createElement('option'), {
                            'value': 0,
                            'disabled': 'disabled',
                            'selected': 'selected',
                            textContent: 'Выбрать значение характеристики',
                        }));

                        for (i = 0; i < data.length; i++) {
                            let opt = Object.assign(document.createElement('option'), {
                                'value': data[i].id,
                                textContent: data[i].value
                            });
                            select.appendChild(opt);
                        }

                        featureValueWrapperDop.innerHTML = "";
                        featureValueWrapperDop.appendChild(select);
                    }
                });
        });


        const form = document.getElementById("massadd-form");
        form.addEventListener('submit', function (e) {
            e.stopPropagation();
            e.preventDefault();

            const elements = form.elements;
            for (let i = 0, element; element = elements[i++];) {
                element.classList.remove('error');
            }

            fetch('?plugin=massadd&action=setproduct',
                {
                    method: 'POST',
                    body: new FormData(form)
                }).then(response => response.json())
                .then(result => {
                    if (result.status == 'ok') {
                        let data = JSON.parse(result.data);

                        if (data.status === 'err') {
                            console.log(data.err)
                            for (let prop in data.err) {
                                try {
                                    document.querySelector(`*[name="${prop}"]`).classList.add('error');
                                } catch (e) {
                                    console.log(e)
                                }
                            }
                        } else {
                            errOut.innerHTML = '';

                            if (data.err != '') {
                                data.err.forEach(function (item) {
                                    let p = document.createElement("p");
                                    p.innerHTML = "ID:" + item.id + " Имя:" + item.name;

                                    errOut.appendChild(p);
                                });
                            }
                            alert("Привязка прошла!")

                        }
                    }
                });
        });
    }
});

