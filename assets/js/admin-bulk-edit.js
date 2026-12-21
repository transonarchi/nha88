jQuery(document).ready(function($) {
    // Lắng nghe sự kiện click nút "Áp dụng" (Apply) ở đầu hoặc cuối bảng
    $('#doaction, #doaction2').on('click', function(e) {
        var action = $(this).prev('select').val();

        if (action === 'edit') {
            // Chờ giao diện Bulk Edit hiển thị ra DOM
            setTimeout(function() {
                var $bulkRow = $('#bulk-edit');
                
                // Lấy slug taxonomy truyền từ PHP sang (hoặc mặc định nếu không khai báo)
                var taxonomy = (typeof bulkEditSettings !== 'undefined' && bulkEditSettings.taxonomy) 
                                ? bulkEditSettings.taxonomy 
                                : '';
                
                if(taxonomy==='') return;

                // 1. Lấy ID các bài viết đang được tích chọn
                var postIDs = [];
                $('#the-list input[type="checkbox"][name="post[]"]:checked').each(function() {
                    postIDs.push($(this).val());
                });

                if (postIDs.length === 0) return;

                // 2. Đếm số lần xuất hiện của từng term trong các bài viết được chọn
                var termCounts = {};
                var totalPosts = postIDs.length;

                $.each(postIDs, function(i, id) {
                    var $postRow = $('#post-' + id);
                    var classes = $postRow.attr('class') ? $postRow.attr('class').split(/\s+/) : [];
                    
                    $.each(classes, function(j, className) {
                        if (className.indexOf(taxonomy + '-') === 0) {
                            var termId = className.replace(taxonomy + '-', '');
                            termCounts[termId] = (termCounts[termId] || 0) + 1;
                        }
                    });
                });

                // 3. Cập nhật 3 trạng thái cho Checkbox
                var $checklist = $bulkRow.find('.' + taxonomy + '-checklist input[type="checkbox"]');
                console.log(termCounts);
                $checklist.each(function() {
                    var $checkbox = $(this);
                    var termId = $checkbox.val();
                    var count = termCounts[termId] || 0;
                    console.log($checkbox);
                    console.log(termId+':'+count);
                    $checkbox.prop('indeterminate', false); // Reset trạng thái gạch ngang

                    if (count === totalPosts) {
                        // Tất cả bài chọn đều có term này -> Tích chọn [✓]
                        $checkbox.prop('checked', true);
                    } else if (count > 0) {
                        // Chỉ một số bài có -> Hiện dấu gạch ngang [-]
                        $checkbox.prop('checked', false);
                        $checkbox.prop('indeterminate', true);
                    } else {
                        // Không bài nào có -> Bỏ tích [ ]
                        $checkbox.prop('checked', false);
                    }
                });

            }, 100);
        }
    });
});