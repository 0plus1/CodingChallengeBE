# Nurse Rostering

## Challenge

You just started work for a startup that sells medical rostering software. They’ve just landed a new client, a major hospital, and everyone’s excited! However, the HR policies at the hospital are too complex for the software to handle.

At the hospital nurses work a rotating shift system. There are three work shifts per day; a morning shift, an evening shift and a night shift. Each day, all three shifts need to be filled.

Your task is to develop a rostering system that implements the following policies:

- Five nurses need to be on staff for each shift.
- Nurses must not be expected to work more than one shift per day.

The rostering system should calculate and output the nursing roster for any time period (specified by a start and end date).

A list of rosterable nurses has been provided in the file `storage/app/sample_data/nurses.json`.

## Scaffold Code

Some code has already been provided to help save you time. This focusses on the following areas.

1. Providing a command line interface so that this app can be called with parameters and provide help information.
2. Handling of input and output, such as parsing a file of nurses, and formatting the resulting roster to text, for printing to standard out.
3. A few basic data classes such as Roster and Nurse, mainly provided so that the input and output handling code has something to work with.

You may want to start by looking at the `RosterBuilderRepository` class which is intended to do the work of creating the Roster.

## Running

This app is designed to be from the command line using:

```
php artisan app:generate-roster --help
```

Doing so with no params should print out usage information.

## Tests

You can run tests with `php artisan test`. Tests for the scaffold code have been provided.

## Implementation Notes
- Few code updates were made to the scaffold code. The main changes were to the RosterBuilderRepository class.
- The RosterBuilderRepository class was updated to use the RosterBuilder class to build the roster.
- Leveraged Laravel's collections for efficient data manipulation.
- Made use of PHP type hinting for better clarity and error handling.

### Rostering Algorithm:
Initialization:

1. Start with a pool of all nurses.
2. For each day and each shift type:
   - Pick the first set of available nurses.
   - Move these nurses to the end of the pool for rotation.
   - Assign them to the shift. 
    
**Rotation** Mechanism: by sending assigned nurses to the back of the list, ensure fair distribution and prevent them from working consecutive shifts.

### Areas of Improvement:
While the system meets the primary requirements, there are some areas where the solution could be further enhanced:

- Handling Extremely Large Sets of Nurses: Currently, the system works efficiently with a reasonable number of nurses. However, performance optimizations might be needed for an extremely large dataset.
- Validation: The system currently assumes that the input data is valid. However, it would be good to add some validation to ensure that the input data is valid.

### How to run the code
```bash
php artisan app:generate-roster sample_data/nurses.json "2023-10-07" "2023-10-10"
```

#### Screenshot of the output:

![img.png](img.png)
