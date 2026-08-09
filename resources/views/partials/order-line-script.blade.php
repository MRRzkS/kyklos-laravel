@push('scripts')
    <script>
        // Rows are cloned from a template and numbered sequentially, because the
        // server reads the lines as lines[0], lines[1], ... in submission order.
        (function () {
            const lineBody = document.getElementById('order-lines');
            const lineTemplate = document.getElementById('order-line-template');
            const addLineButton = document.getElementById('add-order-line');
            let nextIndex = Number(lineBody.dataset.nextIndex);

            addLineButton.addEventListener('click', function () {
                lineBody.insertAdjacentHTML(
                    'beforeend',
                    lineTemplate.innerHTML.replaceAll('__INDEX__', nextIndex)
                );
                nextIndex += 1;
            });

            lineBody.addEventListener('click', function (event) {
                if (!event.target.matches('[data-remove-line]')) {
                    return;
                }

                // An order without lines cannot be saved, so the last row stays.
                if (lineBody.rows.length > 1) {
                    event.target.closest('tr').remove();
                }
            });
        })();
    </script>
@endpush
