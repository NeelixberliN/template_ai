<?php
/**
 * Comments Template
 * 
 * @package NeelixberliN
 */

if (post_password_required()) {
    return;
}
?>

<div id="comments" class="comments-area">
    
    <?php if (have_comments()) : ?>
        
        <h2 class="comments-title">
            <?php
            $comment_count = get_comments_number();
            if ($comment_count === 1) {
                printf(
                    esc_html__('Ein Kommentar zu &ldquo;%1$s&rdquo;', 'neelixberlin'),
                    '<span>' . get_the_title() . '</span>'
                );
            } else {
                printf(
                    esc_html(_nx(
                        '%1$s Kommentar zu &ldquo;%2$s&rdquo;',
                        '%1$s Kommentare zu &ldquo;%2$s&rdquo;',
                        $comment_count,
                        'comments title',
                        'neelixberlin'
                    )),
                    number_format_i18n($comment_count),
                    '<span>' . get_the_title() . '</span>'
                );
            }
            ?>
        </h2>
        
        <?php the_comments_navigation(); ?>
        
        <ol class="comment-list">
            <?php
            wp_list_comments(array(
                'style'       => 'ol',
                'short_ping'  => true,
                'callback'    => 'neelixberlin_comment',
            ));
            ?>
        </ol>
        
        <?php
        the_comments_navigation();
        
        // Kommentare geschlossen
        if (!comments_open()) :
        ?>
            <p class="no-comments"><?php esc_html_e('Kommentare sind geschlossen.', 'neelixberlin'); ?></p>
        <?php
        endif;
        
    endif; // Check for have_comments()
    
    // Kommentar-Formular
    $consent = empty($commenter['comment_author_email']) ? '' : ' checked="checked"';
    
    $fields = array(
        'author' => '<p class="comment-form-author">' .
                    '<label for="author">' . __('Name', 'neelixberlin') . 
                    (($req) ? ' <span class="required">*</span>' : '') . '</label> ' .
                    '<input id="author" name="author" type="text" value="' . esc_attr($commenter['comment_author']) . 
                    '" size="30" maxlength="245"' . ($req ? ' required="required"' : '') . 
                    ' placeholder="' . __('Dein Name', 'neelixberlin') . '" /></p>',
        
        'email'  => '<p class="comment-form-email">' .
                    '<label for="email">' . __('E-Mail', 'neelixberlin') . 
                    (($req) ? ' <span class="required">*</span>' : '') . '</label> ' .
                    '<input id="email" name="email" type="email" value="' . esc_attr($commenter['comment_author_email']) . 
                    '" size="30" maxlength="100" aria-describedby="email-notes"' . ($req ? ' required="required"' : '') . 
                    ' placeholder="' . __('deine@email.de', 'neelixberlin') . '" /></p>',
        
        'url'    => '<p class="comment-form-url">' .
                    '<label for="url">' . __('Website', 'neelixberlin') . '</label> ' .
                    '<input id="url" name="url" type="url" value="' . esc_attr($commenter['comment_author_url']) . 
                    '" size="30" maxlength="200" placeholder="' . __('https://deine-website.de', 'neelixberlin') . '" /></p>',
        
        'cookies' => '<p class="comment-form-cookies-consent">' .
                     '<input id="wp-comment-cookies-consent" name="wp-comment-cookies-consent" type="checkbox" value="yes"' . $consent . ' /> ' .
                     '<label for="wp-comment-cookies-consent">' . __('Daten in diesem Browser für das nächste Mal speichern.', 'neelixberlin') . '</label></p>',
    );
    
    $comments_args = array(
        'fields'               => $fields,
        'class_form'           => 'comment-form',
        'class_submit'         => 'submit btn',
        'name_submit'          => 'submit',
        'title_reply'          => __('Kommentar schreiben', 'neelixberlin'),
        'title_reply_to'       => __('Antwort auf %s', 'neelixberlin'),
        'title_reply_before'   => '<h3 id="reply-title" class="comment-reply-title">',
        'title_reply_after'    => '</h3>',
        'cancel_reply_before'  => ' <small>',
        'cancel_reply_after'   => '</small>',
        'cancel_reply_link'    => __('Antwort abbrechen', 'neelixberlin'),
        'label_submit'         => __('Kommentar absenden', 'neelixberlin'),
        'submit_button'        => '<input name="%1$s" type="submit" id="%2$s" class="%3$s" value="%4$s" />',
        'submit_field'         => '<p class="form-submit">%1$s %2$s</p>',
        'format'               => 'xhtml',
        'comment_field'        => '<p class="comment-form-comment">' .
                                  '<label for="comment">' . _x('Kommentar', 'noun', 'neelixberlin') . ' <span class="required">*</span></label> ' .
                                  '<textarea id="comment" name="comment" cols="45" rows="8" maxlength="65525" required="required" ' .
                                  'placeholder="' . __('Schreibe hier Deinen Kommentar...', 'neelixberlin') . '"></textarea></p>',
        'must_log_in'          => '<p class="must-log-in">' .
                                  sprintf(
                                      __('Du solltest <a href="%s">angemeldet</a> sein, um einen Kommentar zu schreiben.', 'neelixberlin'),
                                      wp_login_url(apply_filters('the_permalink', get_permalink(get_the_ID())))
                                  ) . '</p>',
        'logged_in_as'         => '<p class="logged-in-as">' .
                                  sprintf(
                                      __('Angemeldet als <a href="%1$s">%2$s</a>. <a href="%3$s" title="Von diesem Konto abmelden">Abmelden?</a>', 'neelixberlin'),
                                      get_edit_user_link(),
                                      $user_identity,
                                      wp_logout_url(apply_filters('the_permalink', get_permalink(get_the_ID())))
                                  ) . '</p>',
        'comment_notes_before' => '<p class="comment-notes">' .
                                  __('Deine E-Mail-Adresse wird nicht veröffentlicht.', 'neelixberlin') . 
                                  ($req ? __(' Erforderliche Felder sind markiert *', 'neelixberlin') : '') .
                                  '</p>',
        'comment_notes_after'  => '',
        'id_form'              => 'commentform',
        'id_submit'            => 'submit',
        'class_container'      => 'comment-respond',
        'action'               => site_url('/wp-comments-post.php'),
    );
    
    comment_form($comments_args);
    ?>
    
</div>

<style>
/* Kommentar-spezifische Styles */
.comments-area {
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(15px);
    border-radius: 16px;
    padding: 30px;
    margin: 30px 0;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.3);
}

.comments-title {
    margin-bottom: 30px;
    color: #2d3748;
    text-align: center;
    background: linear-gradient(135deg, #4facfe, #ff6b6b);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.comment-list {
    list-style: none;
    margin: 0;
    padding: 0;
}

.comment {
    border-bottom: 1px solid rgba(79, 172, 254, 0.1);
    padding: 25px 0;
    margin-bottom: 20px;
}

.comment:last-child {
    border-bottom: none;
    margin-bottom: 0;
}

.comment-body {
    display: flex;
    gap: 20px;
}

.comment-author {
    flex-shrink: 0;
}

.comment-author img {
    border-radius: 50%;
    width: 60px;
    height: 60px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.comment-content {
    flex: 1;
}

.comment-meta {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 15px;
    font-size: 14px;
}

.comment-author .fn {
    font-weight: 600;
    color: #2d3748;
    text-decoration: none;
}

.comment-metadata a {
    color: #718096;
    text-decoration: none;
    transition: color 0.3s ease;
}

.comment-metadata a:hover {
    color: #4facfe;
}

.comment-content p {
    margin-bottom: 15px;
    line-height: 1.7;
}

.reply {
    margin-top: 15px;
}

.comment-reply-link {
    background: rgba(79, 172, 254, 0.1);
    color: #4facfe;
    padding: 6px 12px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.comment-reply-link:hover {
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    color: white;
    transform: translateY(-1px);
}

/* Kommentar-Formular */
.comment-respond {
    background: rgba(255, 255, 255, 0.8);
    border-radius: 12px;
    padding: 25px;
    margin-top: 30px;
    border: 1px solid rgba(79, 172, 254, 0.1);
}

.comment-reply-title {
    margin-bottom: 20px;
    color: #2d3748;
    font-size: 20px;
}

.comment-form {
    display: grid;
    gap: 15px;
}

.comment-form-author,
.comment-form-email,
.comment-form-url {
    display: flex;
    flex-direction: column;
}

.comment-form label {
    margin-bottom: 5px;
    font-weight: 600;
    color: #2d3748;
}

.required {
    color: #e53e3e;
}

.comment-form input[type="text"],
.comment-form input[type="email"],
.comment-form input[type="url"],
.comment-form textarea {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid rgba(79, 172, 254, 0.2);
    border-radius: 8px;
    background: rgba(255, 255, 255, 0.9);
    font-size: 16px;
    transition: all 0.3s ease;
}

.comment-form input:focus,
.comment-form textarea:focus {
    border-color: #4facfe;
    box-shadow: 0 0 0 3px rgba(79, 172, 254, 0.15);
    outline: none;
    background: white;
}

.comment-form textarea {
    resize: vertical;
    min-height: 120px;
}

.comment-form-comment {
    grid-column: 1 / -1;
}

.comment-form-cookies-consent {
    display: flex;
    align-items: center;
    gap: 8px;
    grid-column: 1 / -1;
}

.comment-form-cookies-consent input {
    width: auto;
    margin: 0;
}

.comment-notes {
    color: #718096;
    font-size: 14px;
    margin-bottom: 20px;
    grid-column: 1 / -1;
}

.form-submit {
    grid-column: 1 / -1;
    margin: 0;
}

.no-comments {
    text-align: center;
    color: #718096;
    font-style: italic;
    margin: 30px 0;
    padding: 20px;
    background: rgba(79, 172, 254, 0.05);
    border-radius: 8px;
}

/* Kommentar-Navigation */
.comment-navigation {
    display: flex;
    justify-content: space-between;
    margin: 20px 0;
}

.comment-navigation a {
    background: rgba(79, 172, 254, 0.1);
    color: #4facfe;
    padding: 10px 20px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

.comment-navigation a:hover {
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    color: white;
    transform: translateY(-2px);
}

/* Mobile Responsive */
@media (max-width: 768px) {
    .comment-body {
        flex-direction: column;
        gap: 15px;
    }
    
    .comment-author {
        align-self: flex-start;
    }
    
    .comment-author img {
        width: 50px;
        height: 50px;
    }
    
    .comment-meta {
        flex-direction: column;
        align-items: flex-start;
        gap: 5px;
    }
    
    .comments-area {
        padding: 20px;
    }
    
    .comment-respond {
        padding: 20px;
    }
}

@media (max-width: 480px) {
    .comment-form {
        grid-template-columns: 1fr;
    }
    
    .comment-navigation {
        flex-direction: column;
        gap: 10px;
    }
    
    .comment-navigation a {
        text-align: center;
    }
}
</style>