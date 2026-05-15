(function ($) {
    'use strict';

    function resolveMoveParams($item) {
        var id = $item.data('id');
        if (!id || $item.data('root')) {
            return null;
        }

        var $prev = $item.prev('.dd-item');
        var $next = $item.next('.dd-item');
        var $parentLi = $item.parent('.dd-list').parent('.dd-item');

        if ($prev.length) {
            return { id: id, targetId: $prev.data('id'), position: 'after' };
        }

        if ($next.length) {
            return { id: id, targetId: $next.data('id'), position: 'before' };
        }

        if ($parentLi.length) {
            return { id: id, targetId: $parentLi.data('id'), position: 'child' };
        }

        return null;
    }

    function postMove(params, $container) {
        var config = window.treeAdminConfig || {};
        if (!config.moveUrl) {
            return;
        }

        var data = {
            id: params.id,
            targetId: params.targetId,
            position: params.position
        };
        data[config.csrfParam] = config.csrfToken;

        $container.addClass('is-moving');

        $.post(config.moveUrl, data)
            .done(function (response) {
                if (!response || !response.success) {
                    window.location.reload();
                }
            })
            .fail(function () {
                window.location.reload();
            })
            .always(function () {
                $container.removeClass('is-moving');
            });
    }

    $(function () {
        var $tree = $('#category-tree');
        if (!$tree.length) {
            return;
        }

        var moveTimer = null;

        $tree.nestable({
            maxDepth: 20,
            callback: function ($item) {
                clearTimeout(moveTimer);
                moveTimer = setTimeout(function () {
                    var params = resolveMoveParams($item);
                    if (params) {
                        postMove(params, $tree.closest('.category-index'));
                    }
                }, 300);
            }
        });
    });
}(jQuery));
