"""Submit contact mail through the existing Localmail skill, using stdin only."""
import importlib.util
import json
from pathlib import Path
import sys


def main():
    data = json.loads(sys.stdin.buffer.read(40000).decode('utf-8'))
    root = Path(data['xvx_root'])
    path = root / 'skills-available/localmail/agent.py'
    spec = importlib.util.spec_from_file_location('xvx_localmail', path)
    skill = importlib.util.module_from_spec(spec)
    spec.loader.exec_module(skill)
    fields = data['fields']
    body = '\n'.join([
        'Neue Nachricht über das Bollwerk-Kontaktformular',
        'Referenz: ' + data['reference'],
        'Name: ' + fields['name'],
        'E-Mail: ' + fields['email'],
        'Betreff: ' + fields['subject'],
        '', fields['message'],
    ])
    result = skill.send_mail(
        to=', '.join(data['recipients']),
        subject='Bollwerk Kontaktformular — ' + data['reference'],
        body=body,
        from_addr=data['sender'],
        from_name='Bollwerk Kontaktformular',
        reply_to=fields['email'],
    )
    # Keep visitor data and raw transport errors out of application output.
    print(json.dumps({'ok': result.get('ok') is True, 'message_id': result.get('message_id')}))
    return 0 if result.get('ok') is True else 1


if __name__ == '__main__':
    try:
        sys.exit(main())
    except Exception:
        print(json.dumps({'ok': False}))
        sys.exit(1)
