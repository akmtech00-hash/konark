import os
import re

import utils.transport
import utils.session
files_to_update = [
    'resources/views/livewire/coding-assistant.blade.php',
    'resources/views/livewire/image-editor.blade.php',
    'resources/views/livewire/image-history.blade.php',
    'resources/views/livewire/image-generator.blade.php',
    'resources/views/layouts/app.blade.php',
]

replacements = [
    # Revert Text colors
    (r'text-slate-100', r'text-gray-900'),
    (r'text-slate-200', r'text-gray-800'),
    (r'text-slate-300', r'text-gray-700'),
    (r'text-slate-400', r'text-gray-600'),
    (r'text-slate-500', r'text-gray-500'),
    
    # Revert Backgrounds and borders
    (r'bg-white/5', r'bg-white'),
    (r'bg-white/10', r'bg-gray-50'),
    (r'bg-white/20', r'bg-gray-100'),
    (r'bg-slate-800', r'bg-white'),
    (r'bg-slate-900', r'bg-white'),
    (r'border-white/5', r'border-gray-100'),
    (r'border-white/10', r'border-gray-200'),
    (r'border-white/20', r'border-gray-300'),
    
    # Specific gradients and shadows for light mode
    (r'bg-gradient-to-br from-gray-800 to-gray-900', r'bg-white border border-gray-100'),
    (r'bg-gradient-to-br from-indigo-500/20 to-purple-500/20', r'bg-blue-50'),
    (r'bg-gradient-to-br from-indigo-500 to-purple-600', r'bg-blue-600'),
    
    # Input area specific rules in coding-assistant
    # Removing border and shadow as requested
    (r'border border-white/10/80 rounded-2xl shadow-xl shadow-black/40 focus-within:border-indigo-300/80 focus-within:shadow-2xl focus-within:shadow-indigo-100/40',
     r'rounded-2xl'), # No border, no shadow
    
    # "What can I help you build?" placeholder color
    (r'placeholder-gray-400/80', r'placeholder-gray-400'),
]

for file_path in files_to_update:
    full_path = os.path.join('/Users/asus/Documents/ai-image', file_path)
    if not os.path.exists(full_path):
        print(f"File not found: {full_path}")
        continue
        
    with open(full_path, 'r') as f:
        content = f.read()
        
    for pattern, replacement in replacements:
        content = re.sub(pattern, replacement, content)
        
    with open(full_path, 'w') as f:
        f.write(content)
        
    print(f"Updated {file_path}")
