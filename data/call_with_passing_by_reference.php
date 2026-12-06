<?php
namespace wapmorgan\PhpCodeFixer;

/**
 * @test 5.3
 * @param array $usage_tokens
 * @param string $function
 * @return bool|string
 */
function call_with_passing_by_reference(array $usage_tokens, $function) {
    if (count($usage_tokens) === 1)
        return false;

    // bug #38: invokeArgs() really accepts vars by ref
    if (in_array($function, ['invokeArgs', 'call_user_func_array'], true))
        return false;

    $tree = PhpCodeFixer::makeFunctionCallTree($usage_tokens);
    if (!isset($tree[0])) // when first argument in call is something like `split(($a + $b))`
        return false;
    $data = PhpCodeFixer::divideByComma($tree[0]);
    $data = PhpCodeFixer::trimSpaces($data);

    foreach ($data as $argI => $arg) {
        // PHP 8 lexes "&" followed by a variable as T_AMPERSAND_FOLLOWED_BY_VAR_OR_VARARG.
        $is_ampersand = isset($arg[0]) && ($arg[0] === '&'
            || (is_array($arg[0]) && defined('T_AMPERSAND_FOLLOWED_BY_VAR_OR_VARARG')
                && $arg[0][0] === constant('T_AMPERSAND_FOLLOWED_BY_VAR_OR_VARARG')));
        if ($is_ampersand) {
            if (isset($arg[1]) && is_array($arg[1]) && $arg[1][0] === T_VARIABLE) {
                return 'Call with passing by reference is deprecated. Problem is "&'.$arg[1][1].'"';
            }
        }
    }

    return false;
}
