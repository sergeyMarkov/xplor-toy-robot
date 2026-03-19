# Toy Robot Simulator

A PHP command-line implementation of the Xplor Toy Robot Simulator challenge.

The application simulates a toy robot moving on a square tabletop. It accepts `PLACE`, `MOVE`, `LEFT`, `RIGHT`, and `REPORT` commands, prevents the robot from falling off the board, and ignores commands until the first valid `PLACE`.

## Requirements

- PHP `^8.1`
- [Composer](https://getcomposer.org/)

## Installation

```bash
composer install
```

## Quick Start

Run with a file:

```bash
php bin/toy-robot.php examples/valid-basic.txt
```

Expected output:

```text
0,1,NORTH
```

Note: this CLI implementation expects an input filename as the first argument.

## Challenge Rules Implemented

- The tabletop defaults to `5x5`.
- The robot starts in an unplaced state.
- All commands are ignored until the first valid `PLACE`.
- Invalid `PLACE` commands are ignored.
- Moves that would leave the table are ignored.
- `LEFT` and `RIGHT` rotate the robot without changing position.
- `REPORT` prints `X,Y,FACING` only when the robot has been placed.

## Running Examples

Included example files:

- `examples/valid-basic.txt` -> `0,1,NORTH`
- `examples/valid-turning.txt` -> `1,1,NORTH`
- `examples/valid-replace.txt` -> `3,4,WEST`
- `examples/valid-ignore-until-place.txt` -> `2,1,SOUTH`
- `examples/valid-boundary-safe.txt` -> `3,4,WEST`
- `examples/no-place.txt` -> no output because no valid `PLACE` is ever executed

Example:

```bash
php bin/toy-robot.php examples/valid-boundary-safe.txt
```

## Configuration

The application works without any `.env` file. If `.env` is missing, the in-code defaults are used.

Supported configuration:

- `TABLE_WIDTH`: tabletop width, default `5`
- `TABLE_HEIGHT`: tabletop height, default `5`
- `DEBUG`: when `true`, prints command execution history as a table after processing
- `DEBUG_OUTPUT`: debug destination, supported values are `console` or `file`

`.env` loading is handled by `vlucas/phpdotenv`.

Example `.env`:

```dotenv
TABLE_WIDTH=5
TABLE_HEIGHT=5
DEBUG=false
DEBUG_OUTPUT=console
```

Notes:

- Missing values fall back to defaults.
- Width and height must be in the range `1..100`; invalid values fall back to `5`.
- The default `5x5` size matches the challenge brief.
- Invalid debug output destinations fall back to `console`.

## Debug Output

When `DEBUG=true`, the application produces a history table showing:

- the original command input
- whether the command changed the robot state
- robot state before the command
- robot state after the command
- command output, if any

The destination is controlled by `DEBUG_OUTPUT`:

- `console`: write the debug table to standard error
- `file`: write the debug table to a file under `debug/` next to the input file

## Testing

Run the test suite with:

```bash
composer test
```

The test coverage includes:

- the three prompt examples
- ignoring commands before the first valid `PLACE`
- invalid and malformed commands
- boundary protection
- repeated `PLACE` commands
- whitespace handling in `PLACE`
- simulator history recording

Command sequences for simulator tests are stored under `tests/Fixtures/simulator/`.

## Project Structure

- `bin/toy-robot.php`: CLI entrypoint and bootstrap/config loading
- `src/Robot.php`: core robot state and movement rules
- `src/Table.php`: tabletop boundary context
- `src/BoundaryStrategy.php`: boundary rule abstraction
- `src/HardWallStrategy.php`: default boundary strategy used by the table
- `src/CommandParser.php`: parses raw input lines into commands
- `src/Commands/`: executable command objects
- `src/Simulator.php`: orchestrates parsing, command execution, and history collection
- `src/HistoryEntry.php` and `src/RobotState.php`: debug/history snapshots
- `tests/`: PHPUnit tests
- `examples/`: sample input files for manual runs

## Design Notes

- `Direction` is implemented as a native PHP enum.
- `Position` is modeled as an immutable value object.
- `Robot` owns movement and placement behavior.
- `Table` owns boundary checks and delegates the boundary rule to a strategy.
- `CommandParser` is separate from execution so parsing concerns do not leak into the domain.
- `Simulator` coordinates command execution and keeps a history of state transitions for debug output.

## Tradeoffs

- The challenge brief specifies a `5x5` tabletop, so the implementation defaults to that size. Optional `.env` overrides were added for configuration discipline, but the app still works without configuration.
- A lightweight command pattern and boundary strategy are used.
- The solution avoids introducing framework or infrastructure complexity that is not required by the challenge.
- Debug history is kept at the simulator/CLI layer rather than inside the robot domain object to keep domain rules focused.
- For this CLI implementation, file-based inputs are capped at `10` lines. For better performance and scalability with large files, streaming line-by-line processing is preferable.

## Assumptions

- Invalid commands are ignored rather than treated as fatal errors.
- `REPORT` produces no output when the robot has not been placed.
- Standard output is used for normal `REPORT` output.
- Debug history is intended for human-readable console output, not structured logging.
