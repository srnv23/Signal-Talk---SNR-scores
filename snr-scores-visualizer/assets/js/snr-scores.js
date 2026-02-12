/**
 * SNR Scores Visualizer JavaScript
 * Version: 1.0.0
 */

(function($) {
    'use strict';
    
    /**
     * Initialize the SNR scores visualization
     */
    function initSNRScores() {
        // Animate bars on load
        $('.snr-score-bar').each(function() {
            var $bar = $(this);
            var score = parseFloat($bar.data('score'));
            var width = (score * 10) + '%';
            
            // Start with 0 width
            $bar.css('width', '0%');
            
            // Animate to target width
            setTimeout(function() {
                $bar.css('width', width);
            }, 100);
        });
        
        // Add tooltips on hover
        $('.snr-score-item').hover(
            function() {
                var $item = $(this);
                var score = parseFloat($item.find('.snr-score-bar').data('score'));
                var label = $item.find('.snr-label-text').text();
                
                // Optional: You can add custom tooltip logic here
                $item.addClass('snr-score-hover');
            },
            function() {
                $(this).removeClass('snr-score-hover');
            }
        );
    }
    
    /**
     * Calculate relative performance
     */
    function calculateRelativePerformance() {
        var scores = [];
        
        $('.snr-score-bar').each(function() {
            scores.push(parseFloat($(this).data('score')));
        });
        
        if (scores.length === 0) return;
        
        var maxScore = Math.max.apply(null, scores);
        var minScore = Math.min.apply(null, scores);
        var avgScore = scores.reduce(function(a, b) { return a + b; }) / scores.length;
        
        // Store for potential use
        $('.snr-scores-container').data('max-score', maxScore);
        $('.snr-scores-container').data('min-score', minScore);
        $('.snr-scores-container').data('avg-score', avgScore);
    }
    
    /**
     * Initialize on document ready
     */
    $(document).ready(function() {
        if ($('.snr-scores-container').length > 0) {
            initSNRScores();
            calculateRelativePerformance();
        }
    });
    
    /**
     * Re-initialize if loaded via AJAX
     */
    $(document).on('ajaxComplete', function() {
        if ($('.snr-scores-container').length > 0) {
            initSNRScores();
            calculateRelativePerformance();
        }
    });
    
})(jQuery);
