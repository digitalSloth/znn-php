# Acceptance record: golden vector 7

## Purpose

A mainnet node accepting a block whose nonce came from the built-in `Pow::generate` proves the PoW threshold is not too lenient.

## Preconditions

A test mnemonic whose account 0 holds at least 1 base unit of ZNN and has zero fused QSR. The block sends 1 base unit to the same address.

## Run

From an interactive terminal, run `ZNN_CONFIRM_MAINNET_SEND=send-real-funds php examples/send.php`, with the optional `ZNN_NODE_URL`. Type the mnemonic at the hidden prompt.

## Mnemonic handling

The script reads the mnemonic only from the terminal prompt, never from an environment variable, argument, or file. No mnemonic stays in the shell environment for later processes (such as an agent session) to inherit, and a shell without a terminal cannot run the script. Never export the mnemonic or save it in a file. If the run stops at the prompt, run `stty echo` to restore terminal echo.

## Verify

Run the printed `curl` after about 30 seconds. Pass means the result is non-null, `difficulty > 0`, and `nonce` equals the printed nonce.

## On rejection

A PoW rejection carries the go-zenon error `account-block nonce/difficulty is invalid`. Only on that error: do not retry, apply the phase 1 fallback procedure to `src/Pow.php` in a follow-up, re-run golden vector 2, then repeat this send. Any other error is not a PoW result.

## Record

| Date | Node | Sender address | Block hash | Difficulty | Nonce | Send duration |
| --- | --- | --- | --- | --- | --- | --- |
| pending owner run | pending owner run | pending owner run | pending owner run | pending owner run | pending owner run | pending owner run |
