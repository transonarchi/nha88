(function($) {
    $.fn.numberFormat = function(options) {
        // Cấu hình mặc định
        var settings = $.extend({
            type: 'integer',          // 'integer' hoặc 'decimal'
            thousandsSeparator: ',',  // Dấu phân tách phần nghìn
            decimalSeparator: '.',    // Dấu phân tách thập phân
            allowNegative: false,     // Cho phép nhập số âm (true/false)
            allowEmpty: true,         // Cho phép để trống (true/false)
            defaultValue: '0',        // Giá trị mặc định nếu allowEmpty = false
            decimalPlaces: 'auto'     // Số chữ số thập phân: 'auto' (tự do) hoặc số nguyên (vd: 2)
        }, options);

        function escapeRegExp(string) {
            return string.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
        }

        return this.each(function() {
            var $input = $(this);

            // Hàm xử lý chính (thêm tham số isBlur để biết là đang gõ hay đã nhập xong)
            function formatNumber(value, isBlur) {
                if (value === '' || value === null || value === undefined) {
                    $input.attr('data-raw-value', '');
                    return '';
                }

                var isNegative = settings.allowNegative && value.toString().startsWith('-');

                var validCharsRegex;
                if (settings.type === 'decimal') {
                    var escapedDecimal = escapeRegExp(settings.decimalSeparator);
                    validCharsRegex = new RegExp('[^0-9' + escapedDecimal + ']', 'g');
                } else {
                    validCharsRegex = /[^0-9]/g;
                }

                var cleanedValue = value.toString().replace(validCharsRegex, '');

                if (cleanedValue === '') {
                    $input.attr('data-raw-value', '');
                    return isNegative ? '-' : '';
                }

                var parts = cleanedValue.split(settings.decimalSeparator);
                var intPart = parts[0];
                var decPart = parts.length > 1 ? parts.slice(1).join('') : ''; 

                // 1. Tự động thêm "0" ở phần nguyên nếu người dùng gõ thẳng ".5" -> "0.5"
                if (intPart === '' && decPart !== '') {
                    intPart = '0';
                }

                // 2. Xử lý giới hạn chữ số thập phân
                if (settings.type === 'decimal' && typeof settings.decimalPlaces === 'number' && settings.decimalPlaces >= 0) {
                    // Cắt bớt phần thập phân nếu gõ lố
                    decPart = decPart.substring(0, settings.decimalPlaces);
                    
                    // Nếu đã nhập xong (blur) thì tự động điền thêm số '0' cho đủ độ dài
                    if (isBlur && settings.decimalPlaces > 0 && (intPart !== '' || decPart !== '')) {
                        while (decPart.length < settings.decimalPlaces) {
                            decPart += '0';
                        }
                    }
                }

                // 3. Xóa số 0 vô nghĩa ở đầu
                if (intPart.length > 1 && intPart.startsWith('0')) {
                    intPart = parseInt(intPart, 10).toString();
                }

                // 4. Lưu lại giá trị raw chuẩn để submit Server
                var rawValue = intPart;
                if (settings.type === 'decimal') {
                    // Ghi nhận decPart vào raw nếu có
                    if (decPart !== '' || (isBlur && typeof settings.decimalPlaces === 'number' && settings.decimalPlaces > 0)) {
                        rawValue += '.' + decPart;
                    }
                }
                if (isNegative && rawValue !== '') {
                    rawValue = '-' + rawValue;
                }
                $input.attr('data-raw-value', rawValue);

                // 5. Thêm dấu phân tách phần nghìn cho phần hiển thị
                if (intPart) {
                    var thousandRegex = new RegExp('\\B(?=(\\d{3})+(?!\\d))', 'g');
                    intPart = intPart.replace(thousandRegex, settings.thousandsSeparator);
                }

                // 6. Ghép nối kết quả để hiển thị ra màn hình
                var formattedValue = intPart;
                if (settings.type === 'decimal') {
                    var hasDecSeparator = value.toString().includes(settings.decimalSeparator);
                    
                    if (decPart !== '' || hasDecSeparator) {
                        if (settings.decimalPlaces !== 0) {
                            formattedValue += settings.decimalSeparator + decPart;
                        }
                    } else if (isBlur && typeof settings.decimalPlaces === 'number' && settings.decimalPlaces > 0) {
                        // Bắt buộc hiển thị phần thập phân khi blur nếu có setup cố định
                        formattedValue += settings.decimalSeparator + decPart;
                    }
                }
                if (isNegative) {
                    formattedValue = '-' + formattedValue;
                }

                return formattedValue;
            }

            // Sự kiện khi đang gõ
            $input.on('input', function() {
                var originalValue = this.value;
                var cursorPosition = this.selectionStart;

                // Xử lý với tham số isBlur = false
                var formattedValue = formatNumber(originalValue, false);

                if (originalValue !== formattedValue) {
                    this.value = formattedValue;
                    
                    var diff = formattedValue.length - originalValue.length;
                    var newCursorPos = cursorPosition + diff;
                    if(newCursorPos < 0) newCursorPos = 0;
                    this.setSelectionRange(newCursorPos, newCursorPos);
                }
            });

            // Sự kiện khi người dùng click ra ngoài (blur)
            $input.on('blur', function() {
                var val = this.value;
                if (!settings.allowEmpty && (val === '' || val === '-')) {
                    val = settings.defaultValue;
                }
                // Xử lý với tham số isBlur = true để tự động điền thêm số 0
                this.value = formatNumber(val, true);
            });

            // Khởi tạo lần đầu
            var initValue = $input.val();
            if (!initValue && !settings.allowEmpty) {
                initValue = settings.defaultValue;
            }
            
            if (initValue !== undefined && initValue !== '') {
                $input.val(formatNumber(initValue, true));
            } else {
                $input.attr('data-raw-value', '');
            }
        });
    };
})(jQuery);