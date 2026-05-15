/**
 * Minimal jQuery nestable plugin for drag-and-drop trees.
 * Based on the nestable concept (David Bushell / Nestable).
 */
(function (factory) {
    if (typeof define === 'function' && define.amd) {
        define(['jquery'], factory);
    } else {
        factory(jQuery);
    }
}(function ($) {
    'use strict';

    var hasTouch = 'ontouchstart' in document;

    function Nestable(element, options) {
        this.el = element;
        this.$el = $(element);
        this.options = $.extend({}, Nestable.DEFAULTS, options);
        this.init();
    }

    Nestable.DEFAULTS = {
        maxDepth: 20,
        group: 0,
        callback: null
    };

    Nestable.prototype = {
        init: function () {
            var list = this;
            this.placeEl = $('<div class="dd-placeholder"></div>');
            this.dragEl = null;
            this.dragRoot = null;
            this.dragIndex = 0;

            this.$el.on('mousedown touchstart', '.dd-handle', function (e) {
                var $handle = $(this);
                var $item = $handle.closest('.dd-item');
                if ($item.data('root')) {
                    return;
                }
                list.dragStart(e, $item);
                return false;
            });

            $(document).on('mousemove touchmove', function (e) {
                if (list.dragEl) {
                    list.dragMove(e);
                }
            });

            $(document).on('mouseup touchend', function () {
                if (list.dragEl) {
                    list.dragStop();
                }
            });
        },

        dragStart: function (e, $item) {
            var offset = $item.offset();
            this.dragEl = $item;
            this.dragRoot = $item.parent();
            this.dragIndex = $item.index();
            this.mouse = this._mouseCoords(e);
            this.$el.addClass('dd-drag-active');

            this.placeEl.height($item.height());
            $item.after(this.placeEl);
            $item.addClass('dd-dragging');

            this.dragElOffset = {
                left: offset.left - this.mouse.left,
                top: offset.top - this.mouse.top
            };

            this.dragEl.css({
                position: 'absolute',
                left: offset.left,
                top: offset.top,
                width: $item.width(),
                zIndex: 9999
            }).appendTo('body');
        },

        dragMove: function (e) {
            var mouse = this._mouseCoords(e);
            this.dragEl.css({
                left: mouse.left + this.dragElOffset.left,
                top: mouse.top + this.dragElOffset.top
            });

            var $target = this._findTarget(mouse.top);
            this.placeEl.detach();
            if ($target) {
                $target.place.before(this.placeEl);
            } else {
                this.dragRoot.append(this.placeEl);
            }
        },

        dragStop: function () {
            var $item = this.dragEl;
            var list = this;
            this.placeEl.before($item);
            this.placeEl.detach();
            $item.removeClass('dd-dragging').css({
                position: '',
                left: '',
                top: '',
                width: '',
                zIndex: ''
            });
            this.$el.removeClass('dd-drag-active');
            this.dragEl = null;

            if (typeof this.options.callback === 'function') {
                this.options.callback($item);
            }
        },

        _mouseCoords: function (e) {
            var pageX = e.pageX;
            var pageY = e.pageY;
            if (e.type.indexOf('touch') !== -1 && e.originalEvent.touches.length) {
                pageX = e.originalEvent.touches[0].pageX;
                pageY = e.originalEvent.touches[0].pageY;
            }
            return { left: pageX, top: pageY };
        },

        _findTarget: function (top) {
            var best = null;
            var bestDist = Infinity;
            this.$el.find('.dd-item').each(function () {
                var $el = $(this);
                if ($el.hasClass('dd-dragging')) {
                    return;
                }
                var offset = $el.offset();
                var height = $el.height();
                var mid = offset.top + height / 2;
                var dist = Math.abs(top - mid);
                if (dist < bestDist) {
                    bestDist = dist;
                    best = {
                        el: $el,
                        place: top < mid ? $el : $el.next('.dd-item').length ? $el.next('.dd-item') : $el.children('.dd-list').first()
                    };
                    if (top >= mid && !$el.next('.dd-item').length) {
                        var $list = $el.children('.dd-list');
                        if (!$list.length) {
                            $list = $('<ol class="dd-list"></ol>').appendTo($el);
                        }
                        best.place = $list;
                    }
                }
            });
            return best;
        }
    };

    $.fn.nestable = function (option) {
        return this.each(function () {
            var $this = $(this);
            var data = $this.data('nestable');
            var options = typeof option === 'object' ? option : {};
            if (!data) {
                $this.data('nestable', (data = new Nestable(this, options)));
            }
        });
    };
}));
